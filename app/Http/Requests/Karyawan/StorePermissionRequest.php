<?php

namespace App\Http\Requests\Karyawan;

use Illuminate\Foundation\Http\FormRequest;

class StorePermissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'permission_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time'      => ['required', 'date_format:H:i'],
            'end_time'        => ['required', 'date_format:H:i', 'after:start_time'],
            'reason'          => ['required', 'string', 'max:1000'],
            'attachment'      => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'permission_date' => 'tanggal izin',
            'start_time'      => 'jam mulai',
            'end_time'        => 'jam selesai',
            'reason'          => 'alasan',
            'attachment'      => 'lampiran',
        ];
    }

    public function messages(): array
    {
        return [
            'required'                      => ':attribute wajib diisi.',
            'date'                          => ':attribute bukan tanggal yang valid.',
            'date_format'                   => ':attribute harus berformat jam:menit, contoh 09:30.',
            'permission_date.after_or_equal' => 'Tanggal izin tidak boleh di masa lalu.',
            'end_time.after'                => 'Jam selesai harus setelah jam mulai.',
            'reason.max'                    => 'Alasan maksimal :max karakter.',
            'attachment.mimes'              => 'Lampiran harus berupa file PDF, JPG, atau PNG.',
            'attachment.max'                => 'Ukuran lampiran maksimal 2 MB.',
        ];
    }
}
