<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Karyawan\StoreLeaveRequest;
use App\Http\Requests\Karyawan\UpdateLeaveRequest;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Services\LeaveService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use DomainException;

class LeaveRequestController extends Controller
{
    public function __construct(private LeaveService $service)
    {
    }

    public function index(Request $request): View
    {
        $request->validate(['status' => ['nullable', 'in:pending,approved,rejected,cancelled']]);

        $requests = $request->user()->leaveRequests()
            ->with('leavetype')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('karyawan.cuti.index', compact('requests'));
    }

    public function create(Request $request): View
    {
        $user  = $request->user();
        $types = LeaveType::where('is_active', true)->orderBy('name')->get();

        // [leave_type_id => sisa hari | null (tanpa batas)]
        $available = $types->mapWithKeys(fn ($type) => [
            $type->id => $this->service->availableDays($user, $type, now()->year),
        ]);

        return view('karyawan.cuti.create', compact('types', 'available'));
    }

    public function store(StoreLeaveRequest $request): RedirectResponse
    {
        $this->service->submit(
            $request->user(),
            $request->validated(),
            $request->file('attachment')
        );

        return redirect()->route('karyawan.cuti.index')
            ->with('success', 'Pengajuan cuti berhasil dikirim dan menunggu persetujuan HRD.');
    }

    public function show(LeaveRequest $leaveRequest): View
    {
        $this->authorize('view', $leaveRequest);
        $leaveRequest->load('leavetype', 'decidedBy');

        return view('karyawan.cuti.show', compact('leaveRequest'));
    }

        public function edit(Request $request, LeaveRequest $leaveRequest): View|RedirectResponse
    {
        $this->authorize('view', $leaveRequest);

        if ($request->user()->cannot('update', $leaveRequest)) {
            return $this->notEditable($leaveRequest);
        }

        $user  = $request->user();
        $types = LeaveType::where('is_active', true)->orderBy('name')->get();

        // Sisa kuota tidak menghitung pengajuan yang sedang diedit
        $available = $types->mapWithKeys(fn ($type) => [
            $type->id => $this->service->availableDays($user, $type, now()->year, $leaveRequest->id),
        ]);

        return view('karyawan.cuti.edit', compact('leaveRequest', 'types', 'available'));
    }

    public function update(UpdateLeaveRequest $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $this->authorize('view', $leaveRequest);

        if ($request->user()->cannot('update', $leaveRequest)) {
            return $this->notEditable($leaveRequest);
        }

        try {
            $this->service->update($leaveRequest, $request->validated(), $request->file('attachment'));
        } catch (DomainException $e) {
            return redirect()->route('karyawan.cuti.show', $leaveRequest)->with('error', $e->getMessage());
        }

        return redirect()->route('karyawan.cuti.show', $leaveRequest)
            ->with('success', 'Pengajuan cuti berhasil diperbarui.');
    }

    private function notEditable(LeaveRequest $leaveRequest): RedirectResponse
    {
        return redirect()->route('karyawan.cuti.show', $leaveRequest)
            ->with('error', 'Pengajuan yang sudah diproses (disetujui, ditolak, atau dibatalkan) tidak bisa diubah.');
    }

    public function cancel(LeaveRequest $leaveRequest): RedirectResponse
    {
        $this->authorize('cancel', $leaveRequest);
        $leaveRequest->update(['status' => 'cancelled']);

        return back()->with('success', 'Pengajuan cuti dibatalkan.');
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
}
