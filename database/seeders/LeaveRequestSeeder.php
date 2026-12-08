<?php

namespace Database\Seeders;

use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LeaveRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $budi = User::where('employee_no', 'EMP001')->first();
        $siti = User::where('employee_no', 'EMP002')->first();
        $andi = User::where('employee_no', 'EMP003')->first();

        $hrd = User::where('role', 'hrd')->first();

        $cutiTahunan = LeaveType::where(
            'name',
            'Cuti Tahunan'
        )->first();

        $cutiSakit = LeaveType::where(
            'name',
            'Cuti Sakit'
        )->first();

        $requests = [
            [
                'user_id' => $budi->id,
                'leave_type_id' => $cutiTahunan->id,
                'decided_by' => null,
                'start_date' => now()->addDays(5)->toDateString(),
                'end_date' => now()->addDays(6)->toDateString(),
                'total_days' => 2,
                'reason' => 'Keperluan keluarga',
                'attachment_path' => null,
                'status' => 'pending',
                'decision_note' => null,
                'decided_at' => null,
            ],
            [
                'user_id' => $siti->id,
                'leave_type_id' => $cutiTahunan->id,
                'decided_by' => $hrd->id,
                'start_date' => now()->subDays(10)->toDateString(),
                'end_date' => now()->subDays(9)->toDateString(),
                'total_days' => 2,
                'reason' => 'Keperluan pribadi',
                'attachment_path' => null,
                'status' => 'approved',
                'decision_note' => 'Pengajuan disetujui.',
                'decided_at' => now()->subDays(12),
            ],
            [
                'user_id' => $andi->id,
                'leave_type_id' => $cutiTahunan->id,
                'decided_by' => $hrd->id,
                'start_date' => now()->addDays(10)->toDateString(),
                'end_date' => now()->addDays(12)->toDateString(),
                'total_days' => 3,
                'reason' => 'Keperluan pribadi',
                'attachment_path' => null,
                'status' => 'rejected',
                'decision_note' => 'Pengajuan belum dapat disetujui karena kebutuhan operasional.',
                'decided_at' => now(),
            ],
            [
                'user_id' => $budi->id,
                'leave_type_id' => $cutiSakit->id,
                'decided_by' => $hrd->id,
                'start_date' => now()->subDays(3)->toDateString(),
                'end_date' => now()->subDays(3)->toDateString(),
                'total_days' => 1,
                'reason' => 'Kondisi kesehatan kurang baik',
                'attachment_path' => null,
                'status' => 'approved',
                'decision_note' => 'Pengajuan disetujui.',
                'decided_at' => now()->subDays(4),
            ],
        ];

        foreach ($requests as $request) {
            LeaveRequest::updateOrCreate(
                [
                    'user_id' => $request['user_id'],
                    'reason' => $request['reason'],
                    'start_date' => $request['start_date'],
                ],
                $request
            );
        }
    }
}
