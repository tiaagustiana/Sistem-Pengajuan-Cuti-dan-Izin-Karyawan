<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermissionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'decided_by',
        'permission_date',
        'start_time',
        'end_time',
        'reason',
        'attachment_path',
        'status',
        'decision_note',
        'decided_at',
    ];

    protected $casts = [
        'permission_date'   => 'date',
        'decided_at'        => 'datetime',
    ];

    // Relasi: Pengajuan izin milik user
    public function user(): BelongsTo {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi: Pengajuan izin diputuskan oleh HRD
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
