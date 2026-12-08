<?php

namespace App\Http\Requests\Karyawan;

use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Illuminate\Validation\Rule;

class UpdateLeaveRequest extends StoreLeaveRequest
{
    public function authorize(): bool
    {
        $leaveRequest = $this->route('leaveRequest');

        return $leaveRequest instanceof LeaveRequest
            && $this->user()?->can('update', $leaveRequest) === true;
    }

    public function rules(): array
    {
        $rules    = parent::rules();
        $existing = $this->route('leaveRequest')?->attachment_path;

        // Lampiran yang sudah ada dianggap cukup; wajib hanya bila belum ada dan jenis cutinya memintanya
        $rules['attachment'] = [
            Rule::requiredIf(fn () => ! $existing
                && (bool) LeaveType::find($this->input('leave_type_id'))?->requires_attachment),
            'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048',
        ];

        return $rules;
    }
}
