<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'IT',
                'description' => 'Information Technology',
            ],
            [
                'name' => 'HRD',
                'description' => 'Human Resources Department',
            ],
            [
                'name' => 'Finance',
                'description' => 'Finance Department',
            ],
            [
                'name' => 'Marketing',
                'description' => 'Marketing Department',
            ],
            [
                'name' => 'Operations',
                'description' => 'Operations Department',
            ],
        ];

        foreach ($departments as $department) {
            Department::updateOrCreate(
                ['name' => $department['name']],
                ['description' => $department['description']]
            );
        }
    }
}
