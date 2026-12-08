<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Karyawan\StorePermissionRequest;
use App\Models\PermissionRequest;
use App\Services\PermissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use DomainException;

class PermissionRequestController extends Controller
{
    public function __construct(private PermissionService $service)
    {
    }

    public function index(Request $request): View
    {
        $request->validate(['status' => ['nullable', 'in:pending,approved,rejected,cancelled']]);

        $requests = $request->user()->permissionRequests()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('karyawan.izin.index', compact('requests'));
    }

    public function create(): View
    {
        return view('karyawan.izin.create');
    }

    public function store(StorePermissionRequest $request): RedirectResponse
    {
        $this->service->submit(
            $request->user(),
            $request->validated(),
            $request->file('attachment')
        );

        return redirect()->route('karyawan.izin.index')
            ->with('success', 'Pengajuan izin berhasil dikirim dan menunggu persetujuan HRD.');
    }

    public function show(PermissionRequest $permissionRequest): View
    {
        $this->authorize('view', $permissionRequest);
        $permissionRequest->load('decidedBy');

        return view('karyawan.izin.show', compact('permissionRequest'));
    }

        public function edit(Request $request, PermissionRequest $permissionRequest): View|RedirectResponse
    {
        $this->authorize('view', $permissionRequest);

        if ($request->user()->cannot('update', $permissionRequest)) {
            return $this->notEditable($permissionRequest);
        }

        return view('karyawan.izin.edit', compact('permissionRequest'));
    }

    public function update(StorePermissionRequest $request, PermissionRequest $permissionRequest): RedirectResponse
    {
        $this->authorize('view', $permissionRequest);

        if ($request->user()->cannot('update', $permissionRequest)) {
            return $this->notEditable($permissionRequest);
        }

        try {
            $this->service->update($permissionRequest, $request->validated(), $request->file('attachment'));
        } catch (DomainException $e) {
            return redirect()->route('karyawan.izin.show', $permissionRequest)->with('error', $e->getMessage());
        }

        return redirect()->route('karyawan.izin.show', $permissionRequest)
            ->with('success', 'Pengajuan izin berhasil diperbarui.');
    }

    private function notEditable(PermissionRequest $permissionRequest): RedirectResponse
    {
        return redirect()->route('karyawan.izin.show', $permissionRequest)
            ->with('error', 'Pengajuan yang sudah diproses (disetujui, ditolak, atau dibatalkan) tidak bisa diubah.');
    }

    public function cancel(PermissionRequest $permissionRequest): RedirectResponse
    {
        $this->authorize('cancel', $permissionRequest);
        $permissionRequest->update(['status' => 'cancelled']);

        return back()->with('success', 'Pengajuan izin dibatalkan.');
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
}
