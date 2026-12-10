<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Http\Requests\HRD\EmployeeRequest;
use App\Models\Department;
use App\Models\LeaveBalanceAdjustment;
use App\Models\User;
use App\Services\LeaveBalanceService;
use App\Support\PositionCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function __construct(private LeaveBalanceService $balances)
    {
    }

    public function index(Request $request): View
    {
        $request->validate([
            'q'             => ['nullable', 'string', 'max:100'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'role'          => ['nullable', 'in:hrd,karyawan'],
            'status'        => ['nullable', 'in:active,inactive'],
        ]);

        $search = $request->input('q');

        $employees = User::with('department')
            ->withCount(['leaveRequests', 'permissionRequests']) // dipakai untuk menonaktifkan tombol Hapus
            ->when($search, fn ($q) => $q->where(
                fn ($w) => $w->where('name', 'like', "%{$search}%")
                             ->orWhere('employee_no', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%")
            ))
            ->when($request->filled('department_id'), fn ($q) => $q->where('department_id', $request->department_id))
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->role))
            ->when($request->filled('status'), fn ($q) => $q->where('is_active', $request->status === 'active'))
            ->orderBy('name')
            ->paginate(15)
            ->appends($request->query());

        return view('hrd.karyawan.index', [
            'employees'   => $employees,
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $departments = Department::orderBy('name')->get();

        return view('hrd.karyawan.form', [
            'employee'    => new User(['role' => 'karyawan', 'is_active' => true]),
            'departments' => $departments,
            'positions'   => PositionCatalog::byDepartmentId($departments),
        ]);
    }

    public function store(EmployeeRequest $request): RedirectResponse
    {
        $password = $this->generatePassword();

        $data              = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['password']  = $password; // di-hash otomatis oleh cast 'hashed'

        $employee = User::create($data);

        if ($employee->isKaryawan() && $employee->is_active) {
            $this->balances->generateForUser($employee, now()->year);
        }

        return redirect()->route('hrd.karyawan.index')
            ->with('success', "Karyawan {$employee->name} berhasil ditambahkan.")
            ->with('generated_password', ['name' => $employee->name, 'value' => $password]);
    }

    public function edit(User $employee): View
    {
        $departments = Department::orderBy('name')->get();

        return view('hrd.karyawan.form', [
            'employee'    => $employee,
            'departments' => $departments,
            'positions'   => PositionCatalog::byDepartmentId($departments),
        ]);
    }

    public function update(EmployeeRequest $request, User $employee): RedirectResponse
    {
        $data = $request->validated();

        if ($employee->is($request->user())) {
            // HRD tidak boleh menonaktifkan atau menurunkan role akunnya sendiri
            unset($data['role']);
            $data['is_active'] = true;
        } else {
            $data['is_active'] = $request->boolean('is_active');
        }

        $employee->update($data);

        if ($employee->isKaryawan() && $employee->is_active) {
            $this->balances->generateForUser($employee, now()->year);
        }

        return redirect()->route('hrd.karyawan.index')
            ->with('success', "Data {$employee->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, User $employee): RedirectResponse
    {
        if ($employee->is($request->user())) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        if ($reason = $this->deletionBlocker($employee)) {
            return back()->with('error', $reason);
        }

        DB::transaction(function () use ($employee) {
            // Hanya saldo kosong yang sampai di sini (sudah dicek di deletionBlocker).
            // Wajib dihapus lebih dulu karena FK-nya restrictOnDelete.
            $employee->leaveBalances()->delete();
            $employee->delete();
        });

        return redirect()->route('hrd.karyawan.index')
            ->with('success', "Akun {$employee->name} berhasil dihapus.");
    }

    public function toggleStatus(Request $request, User $employee): RedirectResponse
    {
        if ($employee->is($request->user())) {
            return back()->with('error', 'Anda tidak bisa menonaktifkan akun Anda sendiri.');
        }

        $employee->update(['is_active' => ! $employee->is_active]);

        if ($employee->is_active && $employee->isKaryawan()) {
            $this->balances->generateForUser($employee, now()->year);
        }

        return back()->with('success', $employee->is_active
            ? "Akun {$employee->name} diaktifkan."
            : "Akun {$employee->name} dinonaktifkan.");
    }

    public function resetPassword(User $employee): RedirectResponse
    {
        $password = $this->generatePassword();
        $employee->update(['password' => $password]);

        return back()
            ->with('success', "Password {$employee->name} berhasil direset.")
            ->with('generated_password', ['name' => $employee->name, 'value' => $password]);
    }

    /** Alasan akun tidak boleh dihapus, atau null kalau aman dihapus. */
    private function deletionBlocker(User $employee): ?string
    {
        if ($employee->leaveRequests()->exists() || $employee->permissionRequests()->exists()) {
            return "{$employee->name} sudah memiliki riwayat pengajuan cuti atau izin. "
                . 'Nonaktifkan akunnya saja agar riwayat dan laporan tetap utuh.';
        }

        // FK decided_by dan adjusted_by memakai nullOnDelete: menghapus akun ini akan menghilangkan jejak keputusannya
        $leftDecisions = $employee->decidedLeaveRequests()->exists()
            || $employee->decidedPermissionRequests()->exists()
            || LeaveBalanceAdjustment::where('adjusted_by', $employee->id)->exists();

        if ($leftDecisions) {
            return "{$employee->name} pernah memutuskan pengajuan atau menyesuaikan saldo. "
                . 'Nonaktifkan akunnya saja agar jejak keputusan tetap tercatat.';
        }

        $touchedBalance = $employee->leaveBalances()
            ->where(fn ($q) => $q->where('used_days', '>', 0)->orWhereHas('adjustments'))
            ->exists();

        if ($touchedBalance) {
            return "Saldo cuti {$employee->name} sudah pernah dipakai atau disesuaikan. Nonaktifkan akunnya saja.";
        }

        return null;
    }

    /** 8 karakter acak + 2 angka, jadi pasti mengandung huruf dan angka. */
    private function generatePassword(): string
    {
        return Str::random(8) . random_int(10, 99);
    }
}
