<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class LeaveTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $leaveTypes = [
            [
                'name' => 'Cuti Tahunan',
                'default_quota_days' => 12,
                'requires_attachment' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Cuti Sakit',
                'default_quota_days' => 0,
                'requires_attachment' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Cuti Melahirkan',
                'default_quota_days' => 90,
                'requires_attachment' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Cuti Khusus',
                'default_quota_days' => 0,
                'requires_attachment' => true,
                'is_active' => true,
            ],
        ];

        foreach ($leaveTypes as $leaveType) {
            LeaveType::updateOrCreate(
                ['name' => $leaveType['name']],
                $leaveType
            );
        }
    }
}
