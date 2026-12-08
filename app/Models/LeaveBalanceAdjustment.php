<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveBalanceAdjustment extends Model
{
    use HasFactory;

    protected $fillable = [
        'leave_balance_id',
        'adjusted_by',
        'old_quota',
        'new_quota',
        'note',
    ];

    protected $casts = [
        'old_quota' => 'integer',
        'new_quota' => 'integer',
    ];

    public function leaveBalance()
    {
        return $this->belongsTo(LeaveBalance::class, 'leave_balance_id');
    }

    public function adjuster()
    {
        return $this->belongsTo(User::class, 'adjusted_by');
    }
}
