<?php

namespace Database\Seeders;

use App\Models\PermissionRequest;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $budi = User::where('employee_no', 'EMP001')->first();
        $siti = User::where('employee_no', 'EMP002')->first();
        $hrd = User::where('role', 'hrd')->first();

        $requests = [
            [
                'user_id' => $budi->id,
                'decided_by' => null,
                'permission_date' => now()->addDays(2)->toDateString(),
                'start_time' => '10:00:00',
                'end_time' => '12:00:00',
                'reason' => 'Keperluan pribadi',
                'attachment_path' => null,
                'status' => 'pending',
                'decision_note' => null,
                'decided_at' => null,
            ],
            [
                'user_id' => $siti->id,
                'decided_by' => $hrd->id,
                'permission_date' => now()->subDays(2)->toDateString(),
                'start_time' => '13:00:00',
                'end_time' => '15:00:00',
                'reason' => 'Keperluan keluarga',
                'attachment_path' => null,
                'status' => 'approved',
                'decision_note' => 'Pengajuan izin disetujui.',
                'decided_at' => now()->subDays(3),
            ]
        ];

        foreach ($requests as $request) {
            PermissionRequest::updateOrCreate(
                [
                    'user_id' => $request['user_id'],
                    'reason' => $request['reason'],
                    'permission_date' => $request['permission_date'],
                ],
                $request
            );
        }
    }
}
