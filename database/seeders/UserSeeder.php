<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $it = Department::where('name', 'IT')->first();
        $hrd = Department::where('name', 'HRD')->first();
        $finance = Department::where('name', 'Finance')->first();
        $marketing = Department::where('name', 'Marketing')->first();

        $users = [
            [
                'employee_no' => 'HRD001',
                'name' => 'Administrator HRD',
                'email' => 'hrd@example.com',
                'password' => 'password123',
                'role' => 'hrd',
                'department_id' => $hrd->id,
                'position' => 'HRD Manager',
                'phone' => '081234567890',
                'hire_date' => '2022-01-01',
                'is_active' => true,
            ],
            [
                'employee_no' => 'EMP001',
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'password' => 'password123',
                'role' => 'karyawan',
                'department_id' => $it->id,
                'position' => 'IT Support',
                'phone' => '081234567891',
                'hire_date' => '2023-01-01',
                'is_active' => true,
            ],
            [
                'employee_no' => 'EMP002',
                'name' => 'Siti Rahma',
                'email' => 'siti@example.com',
                'password' => 'password123',
                'role' => 'karyawan',
                'department_id' => $finance->id,
                'position' => 'Finance Staff',
                'phone' => '081234567892',
                'hire_date' => '2023-06-01',
                'is_active' => true,
            ],
            [
                'employee_no' => 'EMP003',
                'name' => 'Andi Pratama',
                'email' => 'andi@example.com',
                'password' => 'password123',
                'role' => 'karyawan',
                'department_id' => $marketing->id,
                'position' => 'Marketing Staff',
                'phone' => '081234567893',
                'hire_date' => '2024-01-01',
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['employee_no' => $user['employee_no']],
                $user
            );
        }
    }
}
