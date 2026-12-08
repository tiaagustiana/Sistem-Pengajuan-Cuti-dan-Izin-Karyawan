<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'leave_type_id',
        'decided_by',
        'start_date',
        'end_date',
        'total_days',
        'reason',
        'attachment_path',
        'status',
        'decision_note',
        'decided_at',
    ];

    protected $casts = [
        'start_date'    => 'date',
        'end_date'      => 'date',
        'total_days'    => 'integer',
        'decided_at'    => 'datetime',
    ];

    // Relasi: Pengajuan cuti milik user
    public function user(): BelongsTo {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi: Pengajuan cuti memiliki LeaveType
    public function leavetype(): BelongsTo {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }

    // Relasi: Pengajuan cuti diputuskan oleh HRD
    public function decidedBy(): BelongsTo {
        return $this->belongsTo(User::class, 'decided_by');
    }

    // Memeriksa apakah pengajuan masih pending
    public function isPending(): bool {
        return $this->status === 'pending';
    }

    // Memeriksa apakah pengajuan disetujui
    public function isApproved(): bool {
        return $this->status === 'approved';
    }

    // Memeriksa apakah pengajuan ditolak
    public function isRejected(): bool {
        return $this->status === 'rejected';
    }
}
