<?php

namespace App\Policies;

use App\Models\PermissionRequest;
use App\Models\User;

class PermissionRequestPolicy
{
    // Karyawan hanya boleh melihat miliknya; HRD boleh melihat semua
    public function view(User $user, PermissionRequest $permissionRequest): bool
    {
        return $user->isHrd() || (int) $permissionRequest->user_id === $user->id;
    }

    // Pembatalan: hanya pemilik, dan hanya selama masih pending
    public function cancel(User $user, PermissionRequest $permissionRequest): bool
    {
        return (int) $permissionRequest->user_id === $user->id
            && $permissionRequest->isPending();
    }

    // Persetujuan/penolakan: hanya HRD, dan hanya yang masih pending
    public function decide(User $user, PermissionRequest $permissionRequest): bool
    {
        return $user->isHrd();
    }

    public function update(User $user, PermissionRequest $permissionRequest): bool
    {
        return (int) $permissionRequest->user_id === $user->id
            && $permissionRequest->isPending();
    }
}
