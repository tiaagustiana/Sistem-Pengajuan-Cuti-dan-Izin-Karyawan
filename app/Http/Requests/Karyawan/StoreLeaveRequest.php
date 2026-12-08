<?php

namespace App\Http\Requests\Karyawan;

use App\Models\LeaveType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeaveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dijaga middleware role:karyawan
    }

    public function rules(): array
    {
        return [
            'leave_type_id' => ['required', Rule::exists('leave_types', 'id')->where('is_active', true)],
            'start_date'    => ['required', 'date', 'after_or_equal:today'],
            'end_date'      => ['required', 'date', 'after_or_equal:start_date'],
            'reason'        => ['required', 'string', 'max:1000'],
            'attachment'    => [
                Rule::requiredIf(fn () => (bool) LeaveType::find($this->input('leave_type_id'))?->requires_attachment),
                'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'leave_type_id' => 'jenis cuti',
            'start_date'    => 'tanggal mulai',
            'end_date'      => 'tanggal selesai',
            'reason'        => 'alasan',
            'attachment'    => 'lampiran',
        ];
    }

    public function messages(): array
    {
        return [
            'required'                  => ':attribute wajib diisi.',
            'date'                      => ':attribute bukan tanggal yang valid.',
            'leave_type_id.exists'      => 'Jenis cuti tidak valid.',
            'start_date.after_or_equal' => 'Tanggal mulai tidak boleh di masa lalu.',
            'end_date.after_or_equal'   => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'reason.max'                => 'Alasan maksimal :max karakter.',
            'attachment.mimes'          => 'Lampiran harus berupa file PDF, JPG, atau PNG.',
            'attachment.max'            => 'Ukuran lampiran maksimal 2 MB.',
        ];
    }
}
