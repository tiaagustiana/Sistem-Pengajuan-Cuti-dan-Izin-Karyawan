<?php

namespace App\Services;

use App\Models\LeaveRequest;
use App\Models\PermissionRequest;
use App\Models\User;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PermissionService
{
    public function __construct(private LeaveService $leaveService)
    {
    }

    public function submit(User $user, array $data, ?UploadedFile $attachment = null): PermissionRequest
    {
        [$date, $start, $end] = $this->checkRules($user, $data);

        $path = $attachment?->store('permission-attachments');

        return PermissionRequest::create([
            'user_id'         => $user->id,
            'permission_date' => $date,
            'start_time'      => $start,
            'end_time'        => $end,
            'reason'          => $data['reason'],
            'attachment_path' => $path,
            'status'          => 'pending',
        ]);
    }

    /** Ubah pengajuan izin yang masih pending. */
    public function update(PermissionRequest $permissionRequest, array $data, ?UploadedFile $attachment = null): PermissionRequest
    {
        $oldPath = null;

        $updated = DB::transaction(function () use ($permissionRequest, $data, $attachment, &$oldPath) {
            $locked = PermissionRequest::with('user')
                ->whereKey($permissionRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $locked->isPending()) {
                throw new DomainException('Pengajuan ini sudah diproses sehingga tidak bisa diubah.');
            }

            [$date, $start, $end] = $this->checkRules($locked->user, $data, $locked->id);

            $oldPath = $locked->attachment_path;

            $locked->update([
                'permission_date' => $date,
                'start_time'      => $start,
                'end_time'        => $end,
                'reason'          => $data['reason'],
                'attachment_path' => $attachment ? $attachment->store('permission-attachments') : $oldPath,
            ]);

            return $locked;
        });

        if ($attachment && $oldPath) {
            Storage::delete($oldPath);
        }

        return $updated;
    }

    /** Aturan bisnis bersama untuk pengajuan baru dan edit. Mengembalikan [tanggal, mulai, selesai]. */
    private function checkRules(User $user, array $data, ?int $ignoreId = null): array
    {
        $date  = Carbon::parse($data['permission_date'])->startOfDay();
        $start = $data['start_time']; // format H:i
        $end   = $data['end_time'];

        if (! $this->leaveService->isWorkingDay($date)) {
            $this->fail('permission_date', 'Tanggal yang dipilih bukan hari kerja (akhir pekan atau libur nasional).');
        }

        $workStart = config('leave.work_start');
        $workEnd   = config('leave.work_end');

        if ($start < $workStart || $end > $workEnd) {
            $this->fail('start_time', "Izin harus berada dalam jam kerja ({$workStart}–{$workEnd}).");
        }

        if ($this->hasLeaveOnDate($user, $date)) {
            $this->fail('permission_date', 'Pada tanggal tersebut Anda sudah memiliki pengajuan cuti yang aktif.');
        }

        if ($this->hasTimeOverlap($user, $date, $start, $end, $ignoreId)) {
            $this->fail('start_time', 'Jam bertabrakan dengan pengajuan izin lain pada tanggal yang sama.');
        }

        return [$date, $start, $end];
    }

    private function hasLeaveOnDate(User $user, Carbon $date): bool
    {
        return LeaveRequest::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->whereDate('start_date', '<=', $date->toDateString())
            ->whereDate('end_date', '>=', $date->toDateString())
            ->exists();
    }

    private function hasTimeOverlap(User $user, Carbon $date, string $start, string $end, ?int $ignoreId = null): bool
    {
        return PermissionRequest::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->whereDate('permission_date', $date->toDateString())
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->exists();
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
