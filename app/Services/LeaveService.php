<?php

namespace App\Services;

use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class LeaveService
{
    public function isHoliday(Carbon $date): bool
    {
        return in_array($date->format('m-d'), config('leave.fixed_holidays', []), true)
            || in_array($date->toDateString(), config('leave.holidays', []), true);
    }

    public function isWorkingDay(Carbon $date): bool
    {
        return ! $date->isWeekend() && ! $this->isHoliday($date);
    }

    public function countWorkingDays(Carbon $start, Carbon $end): int
    {
        $days = 0;

        foreach (CarbonPeriod::create($start, $end) as $date) {
            if ($this->isWorkingDay($date)) {
                $days++;
            }
        }

        return $days;
    }

    /** Total hari pengajuan pending per jenis cuti: [leave_type_id => hari]. $ignoreId = pengajuan yang sedang diedit. */
    public function pendingDaysByType(User $user, int $year, ?int $ignoreId = null): Collection
    {
        return LeaveRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->whereYear('start_date', $year)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->selectRaw('leave_type_id, SUM(total_days) as days')
            ->groupBy('leave_type_id')
            ->pluck('days', 'leave_type_id');
    }

    /** Sisa kuota yang boleh diajukan. null = tanpa batas. */
    public function availableDays(User $user, LeaveType $type, int $year, ?int $ignoreId = null): ?int
    {
        if ($type->default_quota_days === 0) {
            return null;
        }

        $balance = LeaveBalance::where('user_id', $user->id)
            ->where('leave_type_id', $type->id)
            ->where('year', $year)
            ->first();

        if (! $balance) {
            return 0;
        }

        $pending = (int) $this->pendingDaysByType($user, $year, $ignoreId)->get($type->id, 0);

        return max(0, $balance->quota_days - $balance->used_days - $pending);
    }

    public function hasOverlap(User $user, Carbon $start, Carbon $end, ?int $ignoreId = null): bool
    {
        return LeaveRequest::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->whereDate('start_date', '<=', $end->toDateString())
            ->whereDate('end_date', '>=', $start->toDateString())
            ->exists();
    }

    public function submit(User $user, array $data, ?UploadedFile $attachment = null): LeaveRequest
    {
        [$type, $start, $end, $days] = $this->checkRules($user, $data);

        $path = $attachment?->store('leave-attachments');

        return LeaveRequest::create([
            'user_id'         => $user->id,
            'leave_type_id'   => $type->id,
            'start_date'      => $start,
            'end_date'        => $end,
            'total_days'      => $days,
            'reason'          => $data['reason'],
            'attachment_path' => $path,
            'status'          => 'pending',
        ]);
    }

    /** Ubah pengajuan yang masih pending. Aturan yang sama dengan pengajuan baru. */
    public function update(LeaveRequest $leaveRequest, array $data, ?UploadedFile $attachment = null): LeaveRequest
    {
        $oldPath = null;

        $updated = DB::transaction(function () use ($leaveRequest, $data, $attachment, &$oldPath) {
            // Kunci baris: persetujuan HRD yang berjalan bersamaan akan antre di sini
            $locked = LeaveRequest::with('user')
                ->whereKey($leaveRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $locked->isPending()) {
                throw new DomainException('Pengajuan ini sudah diproses sehingga tidak bisa diubah.');
            }

            [$type, $start, $end, $days] = $this->checkRules($locked->user, $data, $locked->id);

            if ($type->requires_attachment && ! $attachment && ! $locked->attachment_path) {
                $this->fail('attachment', 'Lampiran wajib untuk jenis cuti ini.');
            }

            $oldPath = $locked->attachment_path;

            $locked->update([
                'leave_type_id'   => $type->id,
                'start_date'      => $start,
                'end_date'        => $end,
                'total_days'      => $days,
                'reason'          => $data['reason'],
                'attachment_path' => $attachment ? $attachment->store('leave-attachments') : $oldPath,
            ]);

            return $locked;
        });

        // File lama dihapus hanya setelah perubahan berhasil disimpan
        if ($attachment && $oldPath) {
            Storage::delete($oldPath);
        }

        return $updated;
    }

    /** Aturan bisnis bersama untuk pengajuan baru dan edit. Mengembalikan [jenis, mulai, selesai, hari]. */
    private function checkRules(User $user, array $data, ?int $ignoreId = null): array
    {
        $type  = LeaveType::where('is_active', true)->findOrFail($data['leave_type_id']);
        $start = Carbon::parse($data['start_date'])->startOfDay();
        $end   = Carbon::parse($data['end_date'])->startOfDay();

        if ($start->year !== $end->year) {
            $this->fail('end_date', 'Pengajuan tidak boleh melewati pergantian tahun. Pisahkan menjadi dua pengajuan.');
        }

        $days = $this->countWorkingDays($start, $end);

        if ($days === 0) {
            $this->fail('start_date', 'Rentang tanggal yang dipilih tidak mengandung hari kerja.');
        }

        if ($this->hasOverlap($user, $start, $end, $ignoreId)) {
            $this->fail('start_date', 'Tanggal bertabrakan dengan pengajuan cuti lain yang masih aktif.');
        }

        $this->checkQuota($user, $type, $start->year, $days, $ignoreId);

        return [$type, $start, $end, $days];
    }

    private function checkQuota(User $user, LeaveType $type, int $year, int $days, ?int $ignoreId = null): void
    {
        $available = $this->availableDays($user, $type, $year, $ignoreId);

        if ($available === null) {
            return; // tanpa batas
        }

        $hasBalance = LeaveBalance::where('user_id', $user->id)
            ->where('leave_type_id', $type->id)
            ->where('year', $year)
            ->exists();

        if (! $hasBalance) {
            $this->fail('leave_type_id', "Saldo {$type->name} tahun {$year} belum tersedia. Hubungi HRD.");
        }

        if ($days > $available) {
            $this->fail('leave_type_id', "Sisa kuota {$type->name} tidak cukup (tersedia {$available} hari, diajukan {$days} hari).");
        }
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
