<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'leave_type_id',
        'year',
        'quota_days',
        'used_days',
    ];

    protected $casts = [
        'year'          => 'integer',
        'quota_days'    => 'integer',
        'used_days'     => 'integer',
    ];

    // Relasi: LeaveBalance memiliki User
    public function user(): BelongsTo {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi: LeaveBalance memiliki leavetype
    public function leavetype(): BelongsTo {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }

    // Menghitung sisa kuota cuti
    public function getRemainingDaysAttribute(): int {
        return max(0, $this->quota_days - $this->used_days);
    }

    public function adjustments()
    {
        return $this->hasMany(LeaveBalanceAdjustment::class, 'leave_balance_id');
    }
}
