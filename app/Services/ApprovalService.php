<?php

namespace App\Services;

use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\PermissionRequest;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class ApprovalService
{
    public function approveLeave(LeaveRequest $leaveRequest, User $hrd, ?string $note = null, ?int $version = null): void
    {
        DB::transaction(function () use ($leaveRequest, $hrd, $note, $version) {
            $request = LeaveRequest::with('leavetype')
                ->whereKey($leaveRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $request->isPending()) {
                throw new DomainException('Pengajuan ini sudah diproses atau dibatalkan oleh karyawan.');
            }

            $this->assertNotModified($request, $version);

            $type = $request->leavetype;
            $year = $request->start_date->year;
            $balance = $this->lockBalance($request->user_id, $request->leave_type_id, $year);

            if ($type->default_quota_days !== 0) {
                if (! $balance) {
                    throw new DomainException("Saldo {$type->name} tahun {$year} belum tersedia.");
                }

                if ($balance->remaining_days < $request->total_days) {
                    throw new DomainException(
                        "Sisa kuota {$type->name} tidak cukup (tersedia {$balance->remaining_days} hari)."
                    );
                }
            }

            if ($balance) {
                $balance->update(['used_days' => $balance->used_days + $request->total_days]);
            }

            $request->update([
                'status'        => 'approved',
                'decided_by'    => $hrd->id,
                'decided_at'    => now(),
                'decision_note' => $note,
            ]);
        });
    }

    public function rejectLeave(LeaveRequest $leaveRequest, User $hrd, string $note, ?int $version = null): void
    {
        $this->decide(LeaveRequest::class, $leaveRequest->id, 'rejected', $hrd, $note, $version);
    }

    /** Membatalkan cuti yang sudah disetujui dan mengembalikan saldo. */
    public function revokeLeave(LeaveRequest $leaveRequest, User $hrd, string $note): void
    {
        DB::transaction(function () use ($leaveRequest, $hrd, $note) {
            $request = LeaveRequest::whereKey($leaveRequest->id)->lockForUpdate()->firstOrFail();

            if (! $request->isApproved()) {
                throw new DomainException('Hanya pengajuan yang berstatus disetujui yang bisa dibatalkan.');
            }

            if ($request->end_date->lt(today())) {
                throw new DomainException('Cuti ini sudah berakhir dan tidak bisa dibatalkan.');
            }

            $balance = $this->lockBalance($request->user_id, $request->leave_type_id, $request->start_date->year);

            if ($balance) {
                $balance->update(['used_days' => max(0, $balance->used_days - $request->total_days)]);
            }

            $request->update([
                'status'        => 'cancelled',
                'decided_by'    => $hrd->id,
                'decided_at'    => now(),
                'decision_note' => 'Dibatalkan oleh HRD: ' . $note,
            ]);
        });
    }

    public function approvePermission(PermissionRequest $permissionRequest, User $hrd, ?string $note = null, ?int $version = null): void
    {
        $this->decide(PermissionRequest::class, $permissionRequest->id, 'approved', $hrd, $note, $version);
    }

    public function rejectPermission(PermissionRequest $permissionRequest, User $hrd, string $note, ?int $version = null): void
    {
        $this->decide(PermissionRequest::class, $permissionRequest->id, 'rejected', $hrd, $note, $version);
    }

    /** Keputusan sederhana tanpa efek ke saldo (tolak cuti, setuju/tolak izin). */
    private function decide(string $model, int $id, string $status, User $hrd, ?string $note, ?int $version = null): void
    {
        DB::transaction(function () use ($model, $id, $status, $hrd, $note, $version) {
            $request = $model::whereKey($id)->lockForUpdate()->firstOrFail();

            if (! $request->isPending()) {
                throw new DomainException('Pengajuan ini sudah diproses atau dibatalkan oleh karyawan.');
            }

            $this->assertNotModified($request, $version);

            $request->update([
                'status'        => $status,
                'decided_by'    => $hrd->id,
                'decided_at'    => now(),
                'decision_note' => $note,
            ]);
        });
    }

    /** Menolak keputusan bila pengajuan diubah karyawan setelah halaman detail dibuka HRD. */
    private function assertNotModified(Model $request, ?int $version): void
    {
        if ($version !== null && $request->updated_at->timestamp !== $version) {
            throw new DomainException('Pengajuan ini baru saja diubah oleh karyawan. Muat ulang halaman dan periksa kembali sebelum memutuskan.');
        }
    }

    private function lockBalance(int $userId, int $leaveTypeId, int $year): ?LeaveBalance
    {
        return LeaveBalance::where('user_id', $userId)
            ->where('leave_type_id', $leaveTypeId)
            ->where('year', $year)
            ->lockForUpdate()
            ->first();
    }
}
