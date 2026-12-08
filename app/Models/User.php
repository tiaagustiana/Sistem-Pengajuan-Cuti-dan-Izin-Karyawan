<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'department_id',
        'employee_no',
        'name',
        'email',
        'password',
        'role',
        'position',
        'phone',
        'hire_date',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'hire_date'         => 'date',
        'is_active'         => 'boolean',
    ];

    // Relasi: User belongsTo department
    public function department(): BelongsTo {
        return $this->belongsTo(Department::class, 'department_id');
    }

    // Relasi: User memiliki banyak pengajuan cuti
    public function leaveRequests(): HasMany {
        return $this->hasMany(LeaveRequest::class, 'user_id');
    }

    // Relasi: User memiliki banyak pengajuan cuti
    public function permissionRequests(): HasMany {
        return $this->hasMany(PermissionRequest::class, 'user_id');
    }

    // Relasi: User memiliki banyak saldo cuti
    public function leaveBalances(): HasMany {
        return $this->hasMany(LeaveBalance::class, 'user_id');
    }

    // Relasi: User sebagai HRD yang memutuskan pengajuan Cuti
    public function decidedLeaveRequests(): HasMany {
        return $this->hasMany(LeaveRequest::class, 'decided_by');
    }

    // Relasi: User sebagai HRD yang memutuskan pengajuan Izin
    public function decidedPermissionRequests(): HasMany {
        return $this->hasMany(PermissionRequest::class, 'decided_by');
    }

    // Pemeriksaan Role HRD
    public function isHrd(): bool {
        return $this->role === 'hrd';
    }

    // Pemeriksaan Role Karyawan
    public function isKaryawan(): bool {
        return $this->role === 'karyawan';
    }
}
