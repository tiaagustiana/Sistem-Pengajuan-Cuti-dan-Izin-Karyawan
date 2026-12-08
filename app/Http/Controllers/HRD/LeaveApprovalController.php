<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Services\ApprovalService;
use Closure;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LeaveApprovalController extends Controller
{
    public function __construct(private ApprovalService $service)
    {
    }

    public function index(Request $request): View
    {
        $request->validate([
            'status'        => ['nullable', 'in:all,pending,approved,rejected,cancelled'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'q'             => ['nullable', 'string', 'max:100'],
        ]);

        $status = $request->input('status', 'pending');
        $search = $request->input('q');

        $requests = LeaveRequest::with(['user.department', 'leavetype'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->whereHas('user', function ($user) use ($request, $search) {
                $user
                    ->when($request->filled('department_id'),
                        fn ($u) => $u->where('department_id', $request->department_id))
                    ->when($search, fn ($u) => $u->where(
                        fn ($w) => $w->where('name', 'like', "%{$search}%")
                                     ->orWhere('employee_no', 'like', "%{$search}%")
                    ));
            })
            // Yang menunggu: terlama di atas (antrean). Lainnya: terbaru di atas.
            ->when($status === 'pending', fn ($q) => $q->oldest(), fn ($q) => $q->latest())
            ->paginate(15)
            ->appends($request->query());

        return view('hrd.cuti.index', [
            'requests'    => $requests,
            'status'      => $status,
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function show(LeaveRequest $leaveRequest): View
    {
        $this->authorize('view', $leaveRequest);
        $leaveRequest->load('user.department', 'leavetype', 'decidedBy');

        $balance = LeaveBalance::where('user_id', $leaveRequest->user_id)
            ->where('leave_type_id', $leaveRequest->leave_type_id)
            ->where('year', $leaveRequest->start_date->year)
            ->first();

        return view('hrd.cuti.show', compact('leaveRequest', 'balance'));
    }

    public function approve(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $this->authorize('decide', $leaveRequest);

        $data = $request->validate([
            'decision_note' => ['nullable', 'string', 'max:500'],
            'version'       => ['nullable', 'integer'],
        ], $this->messages());

        return $this->perform(
            fn () => $this->service->approveLeave(
                $leaveRequest, $request->user(), $data['decision_note'] ?? null, $this->version($data)
            ),
            'Pengajuan cuti disetujui dan saldo karyawan sudah dikurangi.'
        );
    }

    public function reject(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $this->authorize('decide', $leaveRequest);

        $data = $request->validate([
            'decision_note' => ['required', 'string', 'max:500'],
            'version'       => ['nullable', 'integer'],
        ], $this->messages());

        return $this->perform(
            fn () => $this->service->rejectLeave(
                $leaveRequest, $request->user(), $data['decision_note'], $this->version($data)
            ),
            'Pengajuan cuti ditolak.'
        );
    }

    private function version(array $data): ?int
    {
        return isset($data['version']) ? (int) $data['version'] : null;
    }

    public function revoke(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $this->authorize('revoke', $leaveRequest);

        $data = $request->validate(['decision_note' => ['required', 'string', 'max:500']], $this->messages());

        return $this->perform(
            fn () => $this->service->revokeLeave($leaveRequest, $request->user(), $data['decision_note']),
            'Persetujuan cuti dibatalkan dan saldo karyawan dikembalikan.'
        );
    }

    public function attachment(LeaveRequest $leaveRequest)
    {
        $this->authorize('view', $leaveRequest);

        abort_unless(
            $leaveRequest->attachment_path && Storage::exists($leaveRequest->attachment_path),
            404
        );

        return Storage::response($leaveRequest->attachment_path);
    }

    /** Jalankan aksi; pesan DomainException dari service ditampilkan sebagai flash error. */
    private function perform(Closure $action, string $success): RedirectResponse
    {
        try {
            $action();
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('hrd.cuti.index')->with('success', $success);
    }

    private function messages(): array
    {
        return [
            'decision_note.required' => 'Catatan wajib diisi.',
            'decision_note.max'      => 'Catatan maksimal :max karakter.',
        ];
    }
}
