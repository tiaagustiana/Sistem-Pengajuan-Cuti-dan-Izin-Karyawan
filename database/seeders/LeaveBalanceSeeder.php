<?php

namespace Database\Seeders;

use App\Models\LeaveBalance;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LeaveBalanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::where('role', 'karyawan')->get();
        $leaveTypes = LeaveType::all();

        $usedMap = [
            'EMP001' => ['Cuti Sakit' => 1],
            'EMP002' => ['Cuti Tahunan' => 2],
        ];

        foreach ($users as $user) {
            foreach ($leaveTypes as $leaveType) {
                // Hari terpakai harus sama dengan pengajuan berstatus 'approved'
                // di LeaveRequestSeeder (Siti: cuti tahunan 2 hari, Budi: cuti sakit 1 hari)
                $usedDays = $usedMap[$user->employee_no][$leaveType->name] ?? 0;

                LeaveBalance::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'leave_type_id' => $leaveType->id,
                        'year' => now()->year,
                    ],
                    [
                        'quota_days' => $leaveType->default_quota_days,
                        'used_days' => $usedDays,
                    ]
                );
            }
        }
    }
}
