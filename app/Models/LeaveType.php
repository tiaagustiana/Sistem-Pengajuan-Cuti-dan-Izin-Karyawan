<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeaveType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'default_quota_days',
        'requires_attachment',
        'is_active',
    ];

    protected $casts = [
        'default_quota_days'    => 'integer',
        'requires_attachment'   => 'boolean',
        'is_active'             => 'boolean',
    ];

    // Relasi: LeaveType memiliki banyak LeaveRequest
    public function leaveRequests(): HasMany {
        return $this->hasMany(LeaveRequest::class, 'leave_type_id');
    }

    // Relasi: LeaveType memiliki banyak LeaveBalance
    public function leaveBalance(): HasMany {
        return $this->hasMany(LeaveBalance::class, 'leave_type_id');
    }
}
