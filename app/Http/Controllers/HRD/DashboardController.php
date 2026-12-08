<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\PermissionRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'bulan' => ['nullable', 'date_format:Y-m'],
        ], [
            'bulan.date_format' => 'Format bulan tidak valid.',
        ]);

        $today = today()->toDateString();

        // ---- Sedang cuti / izin hari ini ----
        $onLeaveToday = LeaveRequest::with('user.department', 'leavetype')
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->get();

        $permissionsToday = PermissionRequest::with('user.department')
            ->where('status', 'approved')
            ->whereDate('permission_date', $today)
            ->orderBy('start_time')
            ->get();

        $todayRows = $onLeaveToday->map(fn ($r) => [
            'type'       => 'cuti',
            'name'       => $r->user->name,
            'department' => $r->user->department?->name ?? '-',
            'detail'     => $r->leavetype->name . ', sampai ' . $r->end_date->translatedFormat('d M Y'),
        ])->concat($permissionsToday->map(fn ($r) => [
            'type'       => 'izin',
            'name'       => $r->user->name,
            'department' => $r->user->department?->name ?? '-',
            'detail'     => substr($r->start_time, 0, 5) . '–' . substr($r->end_time, 0, 5)
                            . ' · ' . Str::limit($r->reason, 40),
        ]))->values();

        // ---- Kartu info ----
        $stats = [
            'pending_leaves'      => LeaveRequest::where('status', 'pending')->count(),
            'pending_permissions' => PermissionRequest::where('status', 'pending')->count(),
            'absent_today'        => $todayRows->count(),
            'active_employees'    => User::where('role', 'karyawan')->where('is_active', true)->count(),
        ];

        // ---- Persetujuan menunggu: cuti dan izin digabung dalam satu antrean ----
        $pendingLeaves = LeaveRequest::with('user.department', 'leavetype')
            ->where('status', 'pending')->oldest()->take(10)->get();

        $pendingPermissions = PermissionRequest::with('user.department')
            ->where('status', 'pending')->oldest()->take(10)->get();

        $approvals = $pendingLeaves->map(fn ($r) => [
            'type'       => 'cuti',
            'name'       => $r->user->name,
            'department' => $r->user->department?->name ?? '-',
            'detail'     => $r->leavetype->name,
            'when'       => $r->start_date->isSameDay($r->end_date)
                ? $r->start_date->translatedFormat('d M Y')
                : $r->start_date->translatedFormat('d M') . ' – ' . $r->end_date->translatedFormat('d M Y'),
            'submitted'  => $r->created_at,
            'url'        => route('hrd.cuti.show', $r),
        ])->concat($pendingPermissions->map(fn ($r) => [
            'type'       => 'izin',
            'name'       => $r->user->name,
            'department' => $r->user->department?->name ?? '-',
            'detail'     => Str::limit($r->reason, 30),
            'when'       => $r->permission_date->translatedFormat('d M Y') . ', '
                            . substr($r->start_time, 0, 5) . '–' . substr($r->end_time, 0, 5),
            'submitted'  => $r->created_at,
            'url'        => route('hrd.izin.show', $r),
        ]))->sortBy(fn ($row) => $row['submitted']->timestamp)->values()->take(10);

        // ---- Pie chart: karyawan unik yang cuti dan izin pada satu bulan ----
        // '!' mereset hari ke tanggal 1, supaya bulan pendek (Februari) tidak meluap
        $month = Carbon::createFromFormat('!Y-m', $request->input('bulan') ?: now()->format('Y-m'));
        $from  = $month->copy()->startOfMonth()->toDateString();
        $to    = $month->copy()->endOfMonth()->toDateString();

        $chart = [
            'month'       => $month->format('Y-m'),
            'month_label' => $month->translatedFormat('F Y'),
            'prev'        => $month->copy()->subMonth()->format('Y-m'),
            'next'        => $month->copy()->addMonth()->format('Y-m'),
            // Cuti yang rentangnya menyentuh bulan ini (mulai sebelum akhir bulan, selesai setelah awal bulan)
            'leave'       => LeaveRequest::where('status', 'approved')
                ->whereDate('start_date', '<=', $to)
                ->whereDate('end_date', '>=', $from)
                ->distinct()->count('user_id'),
            'permission'  => PermissionRequest::where('status', 'approved')
                ->whereBetween('permission_date', [$from, $to])
                ->distinct()->count('user_id'),
        ];

        return view('hrd.dashboard', compact('stats', 'approvals', 'todayRows', 'chart'));
    }
}
