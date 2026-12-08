<?php

namespace App\Policies;

use App\Models\LeaveRequest;
use App\Models\User;

class LeaveRequestPolicy
{
    // Karyawan hanya boleh melihat miliknya; HRD boleh melihat semua
    public function view(User $user, LeaveRequest $leaveRequest): bool
    {
        return $user->isHrd() || (int) $leaveRequest->user_id === $user->id;
    }

    // Pembatalan: hanya pemilik, dan hanya selama masih pending
    public function cancel(User $user, LeaveRequest $leaveRequest): bool
    {
        return (int) $leaveRequest->user_id === $user->id
            && $leaveRequest->isPending();
    }

    // Persetujuan/penolakan: hanya HRD. Status dicek di ApprovalService.
    public function decide(User $user, LeaveRequest $leaveRequest): bool
    {
        return $user->isHrd();
    }

    // Pembatalan cuti yang sudah disetujui : hanya HRD
    public function revoke(User $user, LeaveRequest $leaveRequest): bool {
        return $user->isHrd();
    }

    // Edit: hanya pemilik, dan hanya selama masih menunggu
    public function update(User $user, LeaveRequest $leaveRequest): bool
    {
        return (int) $leaveRequest->user_id === $user->id
            && $leaveRequest->isPending();
    }
}
