<?php

namespace App\Http\Requests\HRD;

use App\Support\PositionCatalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware role:hrd
    }

    public function rules(): array
    {
        $employee  = $this->route('employee'); // null saat tambah, model User saat edit
        $positions = PositionCatalog::forDepartmentId($this->input('department_id'));

        return [
            'department_id' => ['nullable', 'exists:departments,id'],
            'employee_no'   => ['required', 'string', 'max:30', Rule::unique('users', 'employee_no')->ignore($employee)],
            'name'          => ['required', 'string', 'max:150'],
            'email'         => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($employee)],
            'phone'         => ['required', 'regex:/^\+?[0-9\s\-]{8,20}$/'],
            // Wajib dipilih bila departemennya punya daftar jabatan, dan harus salah satu dari daftar itu.
            // Tanpa departemen (atau departemen tanpa daftar), jabatan harus kosong.
            'position'      => [
                Rule::requiredIf($positions !== []),
                'nullable', 'string', 'max:255',
                Rule::in($positions),
            ],
            'hire_date'     => ['nullable', 'date', 'before_or_equal:today'],
            // 'sometimes': select role di-disable saat HRD mengedit akunnya sendiri
            'role'          => ['sometimes', 'required', Rule::in(['hrd', 'karyawan'])],
        ];
    }

    public function attributes(): array
    {
        return [
            'department_id' => 'departemen',
            'employee_no'   => 'NIK',
            'name'          => 'nama',
            'email'         => 'email',
            'phone'         => 'nomor telepon',
            'position'      => 'jabatan',
            'hire_date'     => 'tanggal masuk',
            'role'          => 'role',
        ];
    }

    public function messages(): array
    {
        return [
            'required'                  => ':attribute wajib diisi.',
            'email'                     => 'Format email tidak valid.',
            'date'                      => ':attribute bukan tanggal yang valid.',
            'max'                       => ':attribute maksimal :max karakter.',
            'department_id.exists'      => 'Departemen tidak valid.',
            'employee_no.unique'        => 'NIK sudah terdaftar.',
            'email.unique'              => 'Email sudah terdaftar.',
            'phone.regex'               => 'Nomor telepon tidak valid.',
            'position.in'               => 'Jabatan tidak sesuai dengan departemen yang dipilih.',
            'hire_date.before_or_equal' => 'Tanggal masuk tidak boleh di masa depan.',
            'role.in'                   => 'Role tidak valid.',
        ];
    }
}
