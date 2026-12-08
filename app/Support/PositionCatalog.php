<?php

namespace App\Support;

use App\Models\Department;
use Illuminate\Support\Collection;

class PositionCatalog
{
    public const MAX_PER_DEPARTMENT = 5;

    /** Daftar jabatan untuk satu nama departemen (tidak peka huruf besar/kecil). */
    public static function forDepartmentName(?string $name): array
    {
        if (blank($name)) {
            return [];
        }

        foreach (config('positions', []) as $department => $positions) {
            if (mb_strtolower($department) === mb_strtolower(trim($name))) {
                return array_slice(array_values($positions), 0, self::MAX_PER_DEPARTMENT);
            }
        }

        return [];
    }

    public static function forDepartmentId(mixed $departmentId): array
    {
        if (blank($departmentId)) {
            return [];
        }

        $department = Department::find($departmentId);

        return $department ? self::forDepartmentName($department->name) : [];
    }

    /** [department_id => [jabatan, ...]] untuk dropdown berantai di form. */
    public static function byDepartmentId(Collection $departments): array
    {
        return $departments
            ->mapWithKeys(fn ($department) => [$department->id => self::forDepartmentName($department->name)])
            ->all();
    }
}
