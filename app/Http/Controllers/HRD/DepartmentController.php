<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(): View
    {
        return view('hrd.departemen.index', [
            'departments' => Department::withCount('users')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('hrd.departemen.form', ['department' => new Department()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Department::create($this->validated($request));

        return redirect()->route('hrd.departemen.index')
            ->with('success', 'Departemen berhasil ditambahkan.');
    }

    public function edit(Department $department): View
    {
        return view('hrd.departemen.form', compact('department'));
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $department->update($this->validated($request, $department));

        return redirect()->route('hrd.departemen.index')
            ->with('success', 'Departemen berhasil diperbarui.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        // Tanpa pengecekan ini, FK nullOnDelete akan diam-diam mengosongkan departemen para karyawan
        if ($department->users()->exists()) {
            return back()->with('error', "Departemen {$department->name} masih memiliki karyawan. Pindahkan karyawannya terlebih dahulu.");
        }

        $department->delete();

        return redirect()->route('hrd.departemen.index')
            ->with('success', 'Departemen berhasil dihapus.');
    }

    private function validated(Request $request, ?Department $department = null): array
    {
        return $request->validate([
            'name'        => ['required', 'string', 'max:255', Rule::unique('departments', 'name')->ignore($department)],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required'   => 'Nama departemen wajib diisi.',
            'name.max'        => 'Nama departemen maksimal :max karakter.',
            'name.unique'     => 'Nama departemen sudah dipakai.',
            'description.max' => 'Deskripsi maksimal :max karakter.',
        ]);
    }
}
