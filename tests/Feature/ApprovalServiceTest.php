<?php

namespace Tests\Feature;

use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\User;
use App\Services\ApprovalService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApprovalServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_approving_leave_updates_status_and_used_balance(): void
    {
        $employee = User::factory()->create();
        $hrd = User::factory()->create(['role' => 'hrd']);
        $type = LeaveType::create(['name' => 'Cuti Tahunan', 'default_quota_days' => 10]);
        $balance = LeaveBalance::create([
            'user_id' => $employee->id,
            'leave_type_id' => $type->id,
            'year' => now()->year,
            'quota_days' => 10,
            'used_days' => 2,
        ]);
        $request = $this->createLeaveRequest($employee, $type, 3);

        app(ApprovalService::class)->approveLeave($request, $hrd, 'Disetujui');

        $this->assertSame('approved', $request->fresh()->status);
        $this->assertSame($hrd->id, $request->fresh()->decided_by);
        $this->assertSame(5, $balance->fresh()->used_days);
    }

    public function test_approving_leave_fails_when_balance_is_insufficient(): void
    {
        $employee = User::factory()->create();
        $hrd = User::factory()->create(['role' => 'hrd']);
        $type = LeaveType::create(['name' => 'Cuti Tahunan', 'default_quota_days' => 2]);
        $balance = LeaveBalance::create([
            'user_id' => $employee->id,
            'leave_type_id' => $type->id,
            'year' => now()->year,
            'quota_days' => 2,
            'used_days' => 2,
        ]);
        $request = $this->createLeaveRequest($employee, $type, 1);

        try {
            app(ApprovalService::class)->approveLeave($request, $hrd);
            $this->fail('Approval should fail when no quota remains.');
        } catch (DomainException $exception) {
            $this->assertStringContainsString('Sisa kuota', $exception->getMessage());
        }

        $this->assertSame('pending', $request->fresh()->status);
        $this->assertSame(2, $balance->fresh()->used_days);
    }

    public function test_approving_quota_leave_fails_when_balance_is_missing(): void
    {
        $employee = User::factory()->create();
        $hrd = User::factory()->create(['role' => 'hrd']);
        $type = LeaveType::create(['name' => 'Cuti Tahunan', 'default_quota_days' => 10]);
        $request = $this->createLeaveRequest($employee, $type, 1);

        try {
            app(ApprovalService::class)->approveLeave($request, $hrd);
            $this->fail('Approval should fail when the required balance is missing.');
        } catch (DomainException $exception) {
            $this->assertStringContainsString('belum tersedia', $exception->getMessage());
        }

        $this->assertSame('pending', $request->fresh()->status);
    }

    public function test_unlimited_leave_can_be_approved_without_a_balance_record(): void
    {
        $employee = User::factory()->create();
        $hrd = User::factory()->create(['role' => 'hrd']);
        $type = LeaveType::create(['name' => 'Cuti Khusus', 'default_quota_days' => 0]);
        $request = $this->createLeaveRequest($employee, $type, 1);

        app(ApprovalService::class)->approveLeave($request, $hrd);

        $this->assertSame('approved', $request->fresh()->status);
    }

    private function createLeaveRequest(User $employee, LeaveType $type, int $days): LeaveRequest
    {
        return LeaveRequest::create([
            'user_id' => $employee->id,
            'leave_type_id' => $type->id,
            'start_date' => now()->startOfYear()->toDateString(),
            'end_date' => now()->startOfYear()->addDays($days - 1)->toDateString(),
            'total_days' => $days,
            'reason' => 'Keperluan keluarga',
            'status' => 'pending',
        ]);
    }
}
