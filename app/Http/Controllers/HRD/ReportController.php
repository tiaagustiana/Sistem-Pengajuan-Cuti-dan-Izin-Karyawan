<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\LeaveType;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(private ReportService $service)
    {
    }

    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        return view('hrd.laporan.index', [
            'filters'     => $filters,
            'report'      => $this->service->build($filters),
            'departments' => Department::orderBy('name')->get(),
            'leaveTypes'  => LeaveType::orderBy('name')->get(),
        ]);
    }

    public function export(Request $request)
    {
        $filters  = $this->filters($request);
        $report   = $this->service->build($filters);
        $filename = "laporan-{$filters['type']}-{$filters['group']}-{$filters['start']}_sd_{$filters['end']}";

        return Pdf::loadView('hrd.laporan.pdf', compact('report', 'filters'))
            ->setPaper('a4', 'landscape')
            ->download($filename . '.pdf');
    }

    /** Validasi query string dan beri nilai default (bulan berjalan, status disetujui). */
    private function filters(Request $request): array
    {
        $data = $request->validate([
            'type'          => ['nullable', 'in:cuti,izin'],
            'group'         => ['nullable', 'in:detail,karyawan,departemen'],
            'start'         => ['nullable', 'date'],
            'end'           => ['nullable', 'date', 'after_or_equal:start'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'leave_type_id' => ['nullable', 'exists:leave_types,id'],
            'status'        => ['nullable', 'in:all,pending,approved,rejected,cancelled'],
            'q'             => ['nullable', 'string', 'max:100'],
        ], [
            'start.date'           => 'Tanggal awal tidak valid.',
            'end.date'             => 'Tanggal akhir tidak valid.',
            'end.after_or_equal'   => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        return [
            'type'          => $data['type'] ?? 'cuti',
            'group'         => $data['group'] ?? 'detail',
            'start'         => $data['start'] ?? now()->startOfMonth()->toDateString(),
            'end'           => $data['end'] ?? now()->endOfMonth()->toDateString(),
            'department_id' => $data['department_id'] ?? null,
            'leave_type_id' => $data['leave_type_id'] ?? null,
            'status'        => $data['status'] ?? 'approved',
            'q'             => $data['q'] ?? null,
        ];
    }
}
