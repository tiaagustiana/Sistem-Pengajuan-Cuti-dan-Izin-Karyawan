<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\LeaveType;
use App\Services\LeaveBalanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LeaveTypeController extends Controller
{
    public function __construct(private LeaveBalanceService $balances)
    {
    }

    public function index(): View
    {
        return view('hrd.jenis-cuti.index', [
            'leaveTypes' => LeaveType::withCount('leaveRequests')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('hrd.jenis-cuti.form', [
            'leaveType' => new LeaveType(['default_quota_days' => 0, 'is_active' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $leaveType = LeaveType::create($this->validated($request));

        $message = "Jenis cuti {$leaveType->name} berhasil ditambahkan.";

        if ($leaveType->is_active) {
            $count = $this->balances->generateForLeaveType($leaveType, now()->year);
            $message .= " Saldo tahun " . now()->year . " dibuat untuk {$count} karyawan.";
        }

        return redirect()->route('hrd.jenis-cuti.index')->with('success', $message);
    }

    public function edit(LeaveType $leaveType): View
    {
        return view('hrd.jenis-cuti.form', compact('leaveType'));
    }

    public function update(Request $request, LeaveType $leaveType): RedirectResponse
    {
        $leaveType->update($this->validated($request, $leaveType));

        // Idempotent: hanya melengkapi saldo yang belum ada (mis. jenis yang baru diaktifkan kembali)
        if ($leaveType->is_active) {
            $this->balances->generateForLeaveType($leaveType, now()->year);
        }

        return redirect()->route('hrd.jenis-cuti.index')
            ->with('success', 'Jenis cuti berhasil diperbarui.');
    }

    public function destroy(LeaveType $leaveType): RedirectResponse
    {
        $dipakai = $leaveType->leaveRequests()->exists()
            || $leaveType->leaveBalance()->where('used_days', '>', 0)->exists();

        if ($dipakai) {
            return back()->with('error', "Jenis cuti {$leaveType->name} sudah pernah dipakai. Nonaktifkan saja lewat menu Edit.");
        }

        DB::transaction(function () use ($leaveType) {
            $leaveType->leaveBalance()->delete();
            $leaveType->delete();
        });

        return redirect()->route('hrd.jenis-cuti.index')
            ->with('success', 'Jenis cuti berhasil dihapus.');
    }

    private function validated(Request $request, ?LeaveType $leaveType = null): array
    {
        $data = $request->validate([
            'name'               => ['required', 'string', 'max:100', Rule::unique('leave_types', 'name')->ignore($leaveType)],
            'default_quota_days' => ['required', 'integer', 'min:0', 'max:365'],
        ], [
            'name.required'               => 'Nama jenis cuti wajib diisi.',
            'name.max'                    => 'Nama jenis cuti maksimal :max karakter.',
            'name.unique'                 => 'Nama jenis cuti sudah dipakai.',
            'default_quota_days.required' => 'Kuota default wajib diisi.',
            'default_quota_days.integer'  => 'Kuota default harus berupa angka bulat.',
            'default_quota_days.min'      => 'Kuota default tidak boleh negatif.',
            'default_quota_days.max'      => 'Kuota default maksimal :max hari.',
        ]);

        $data['requires_attachment'] = $request->boolean('requires_attachment');
        $data['is_active']           = $request->boolean('is_active');

        return $data;
    }
}
