<?php

namespace App\Services;

use App\Models\LeaveBalance;
use App\Models\LeaveBalanceAdjustment;
use App\Models\LeaveType;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class LeaveBalanceService
{
    /** Buat saldo satu tahun untuk satu karyawan (semua jenis cuti aktif). Aman dipanggil berulang. */
    public function generateForUser(User $user, int $year): int
    {
        $created = 0;

        foreach (LeaveType::where('is_active', true)->get() as $type) {
            $balance = LeaveBalance::firstOrCreate(
                ['user_id' => $user->id, 'leave_type_id' => $type->id, 'year' => $year],
                ['quota_days' => $type->default_quota_days, 'used_days' => 0]
            );

            if ($balance->wasRecentlyCreated) {
                $created++;
            }
        }

        return $created;
    }

    /** Buat saldo satu tahun untuk satu jenis cuti bagi semua karyawan aktif. */
    public function generateForLeaveType(LeaveType $type, int $year): int
    {
        $created = 0;

        User::where('role', 'karyawan')->where('is_active', true)->each(
            function (User $user) use ($type, $year, &$created) {
                $balance = LeaveBalance::firstOrCreate(
                    ['user_id' => $user->id, 'leave_type_id' => $type->id, 'year' => $year],
                    ['quota_days' => $type->default_quota_days, 'used_days' => 0]
                );

                if ($balance->wasRecentlyCreated) {
                    $created++;
                }
            }
        );

        return $created;
    }

    /** Buat saldo satu tahun untuk semua karyawan aktif × semua jenis cuti aktif. */
    public function generateForYear(int $year): int
    {
        $created = 0;

        User::where('role', 'karyawan')->where('is_active', true)->each(
            function (User $user) use ($year, &$created) {
                $created += $this->generateForUser($user, $year);
            }
        );

        return $created;
    }

    /** Ubah kuota satu saldo, dengan catatan dan riwayat. */
    public function adjustQuota(LeaveBalance $balance, int $newQuota, string $note, User $hrd): void
    {
        DB::transaction(function () use ($balance, $newQuota, $note, $hrd) {
            // Kunci baris yang sama dengan yang dikunci proses persetujuan
            $locked = LeaveBalance::with('leavetype')
                ->whereKey($balance->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->leavetype->default_quota_days === 0) {
                throw new DomainException('Jenis cuti ini tanpa batas kuota, tidak ada kuota yang bisa disesuaikan.');
            }

            if ($newQuota < $locked->used_days) {
                throw new DomainException("Kuota baru tidak boleh lebih kecil dari hari yang sudah terpakai ({$locked->used_days} hari).");
            }

            if ($newQuota === $locked->quota_days) {
                throw new DomainException('Kuota baru sama dengan kuota saat ini, tidak ada yang diubah.');
            }

            LeaveBalanceAdjustment::create([
                'leave_balance_id' => $locked->id,
                'adjusted_by'      => $hrd->id,
                'old_quota'        => $locked->quota_days,
                'new_quota'        => $newQuota,
                'note'             => $note,
            ]);

            $locked->update(['quota_days' => $newQuota]);
        });
    }
}
