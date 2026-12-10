<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\LeaveBalance;
use App\Models\LeaveType;
use App\Services\LeaveBalanceService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveBalanceController extends Controller
{
    public function __construct(private LeaveBalanceService $service)
    {
    }

    public function index(Request $request): View
    {
        $request->validate([
            'year'          => ['nullable', 'integer', 'between:2000,2100'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'leave_type_id' => ['nullable', 'exists:leave_types,id'],
            'q'             => ['nullable', 'string', 'max:100'],
        ]);

        $year   = (int) $request->input('year', now()->year);
        $search = $request->input('q');

        // join ke users agar bisa difilter dan diurutkan berdasarkan nama karyawan
        $balances = LeaveBalance::query()
            ->select('leave_balances.*')
            ->join('users', 'users.id', '=', 'leave_balances.user_id')
            ->with(['user.department', 'leavetype'])
            ->where('leave_balances.year', $year)
            ->where('users.role', 'karyawan')
            ->when($request->filled('department_id'), fn ($q) => $q->where('users.department_id', $request->department_id))
            ->when($request->filled('leave_type_id'), fn ($q) => $q->where('leave_balances.leave_type_id', $request->leave_type_id))
            ->when($search, fn ($q) => $q->where(
                fn ($w) => $w->where('users.name', 'like', "%{$search}%")
                             ->orWhere('users.employee_no', 'like', "%{$search}%")
            ))
            ->orderBy('users.name')
            ->orderBy('leave_balances.leave_type_id')
            ->paginate(20)
            ->appends($request->query());

        return view('hrd.saldo.index', [
            'balances'    => $balances,
            'year'        => $year,
            'years'       => range(now()->year + 1, now()->year - 2),
            'departments' => Department::orderBy('name')->get(),
            'leaveTypes'  => LeaveType::orderBy('name')->get(),
        ]);
    }

    public function generate(Request $request): RedirectResponse
    {
        $min = now()->year;
        $max = now()->year + 1;

        $data = $request->validate([
            'year' => ['required', 'integer', "between:{$min},{$max}"],
        ], [
            'year.between' => 'Saldo hanya bisa dibuat untuk tahun ini atau tahun depan.',
        ]);

        $year  = (int) $data['year'];
        $count = $this->service->generateForYear($year);

        return redirect()->route('hrd.saldo.index', ['year' => $year])->with('success', $count > 0
            ? "{$count} saldo baru dibuat untuk tahun {$year}."
            : "Semua saldo tahun {$year} sudah lengkap, tidak ada yang dibuat.");
    }

    public function edit(LeaveBalance $leaveBalance): View|RedirectResponse
    {
        $leaveBalance->load([
            'user.department',
            'leavetype',
            'adjustments' => fn ($q) => $q->latest(),
            'adjustments.adjuster',
        ]);

        if ($leaveBalance->leavetype->default_quota_days === 0) {
            return redirect()->route('hrd.saldo.index', ['year' => $leaveBalance->year])
                ->with('error', 'Jenis cuti ini tanpa batas kuota, tidak ada kuota yang bisa disesuaikan.');
        }

        return view('hrd.saldo.edit', ['balance' => $leaveBalance]);
    }

    public function update(Request $request, LeaveBalance $leaveBalance): RedirectResponse
    {
        $data = $request->validate([
            'quota_days' => ['required', 'integer', 'min:0', 'max:365'],
            'note'       => ['required', 'string', 'max:500'],
        ], [
            'quota_days.required' => 'Kuota baru wajib diisi.',
            'quota_days.integer'  => 'Kuota baru harus berupa angka bulat.',
            'quota_days.min'      => 'Kuota baru tidak boleh negatif.',
            'quota_days.max'      => 'Kuota baru maksimal :max hari.',
            'note.required'       => 'Catatan penyesuaian wajib diisi.',
            'note.max'            => 'Catatan maksimal :max karakter.',
        ]);

        try {
            $this->service->adjustQuota($leaveBalance, (int) $data['quota_days'], $data['note'], $request->user());
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('hrd.saldo.index', ['year' => $leaveBalance->year])
            ->with('success', 'Kuota berhasil disesuaikan.');
    }
}
