<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\PermissionRequest;
use App\Services\ApprovalService;
use Closure;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PermissionApprovalController extends Controller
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

        $requests = PermissionRequest::with(['user.department'])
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
            ->when($status === 'pending', fn ($q) => $q->oldest(), fn ($q) => $q->latest())
            ->paginate(15)
            ->appends($request->query());

        return view('hrd.izin.index', [
            'requests'    => $requests,
            'status'      => $status,
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function show(PermissionRequest $permissionRequest): View
    {
        $this->authorize('view', $permissionRequest);
        $permissionRequest->load('user.department', 'decidedBy');

        return view('hrd.izin.show', compact('permissionRequest'));
    }

    public function approve(Request $request, PermissionRequest $permissionRequest): RedirectResponse
    {
        $this->authorize('decide', $permissionRequest);

        $data = $request->validate([
            'decision_note' => ['nullable', 'string', 'max:500'],
            'version'       => ['nullable', 'integer'],
        ], $this->messages());

        return $this->perform(
            fn () => $this->service->approvePermission(
                $permissionRequest, $request->user(), $data['decision_note'] ?? null, $this->version($data)
            ),
            'Pengajuan izin disetujui.'
        );
    }

    public function reject(Request $request, PermissionRequest $permissionRequest): RedirectResponse
    {
        $this->authorize('decide', $permissionRequest);

        $data = $request->validate([
            'decision_note' => ['required', 'string', 'max:500'],
            'version'       => ['nullable', 'integer'],
        ], $this->messages());

        return $this->perform(
            fn () => $this->service->rejectPermission(
                $permissionRequest, $request->user(), $data['decision_note'], $this->version($data)
            ),
            'Pengajuan izin ditolak.'
        );
    }

    private function version(array $data): ?int
    {
        return isset($data['version']) ? (int) $data['version'] : null;
    }

    public function attachment(PermissionRequest $permissionRequest)
    {
        $this->authorize('view', $permissionRequest);

        abort_unless(
            $permissionRequest->attachment_path && Storage::exists($permissionRequest->attachment_path),
            404
        );

        return Storage::response($permissionRequest->attachment_path);
    }

    private function perform(Closure $action, string $success): RedirectResponse
    {
        try {
            $action();
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('hrd.izin.index')->with('success', $success);
    }

    private function messages(): array
    {
        return [
            'decision_note.required' => 'Catatan wajib diisi.',
            'decision_note.max'      => 'Catatan maksimal :max karakter.',
        ];
    }
}
