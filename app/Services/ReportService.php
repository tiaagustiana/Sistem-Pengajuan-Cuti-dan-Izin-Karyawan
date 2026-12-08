<?php

namespace App\Services;

use App\Models\LeaveRequest;
use App\Models\PermissionRequest;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ReportService
{
    private const STATUS_LABELS = [
        'pending'   => 'Menunggu',
        'approved'  => 'Disetujui',
        'rejected'  => 'Ditolak',
        'cancelled' => 'Dibatalkan',
    ];

    public function build(array $f): array
    {
        return $f['type'] === 'izin'
            ? $this->permissionReport($f)
            : $this->leaveReport($f);
    }

    // ---------------------------------------------------------------- CUTI

    public function leaveReport(array $f): array
    {
        $rows = LeaveRequest::with(['user.department', 'leavetype'])
            ->whereDate('start_date', '>=', $f['start'])
            ->whereDate('start_date', '<=', $f['end'])
            ->when($f['status'] !== 'all', fn ($q) => $q->where('status', $f['status']))
            ->when($f['leave_type_id'], fn ($q) => $q->where('leave_type_id', $f['leave_type_id']))
            ->whereHas('user', fn ($u) => $this->filterUser($u, $f))
            ->orderBy('start_date')
            ->get();

        [$headings, $data] = match ($f['group']) {
            'karyawan'   => $this->leavePerEmployee($rows),
            'departemen' => $this->leavePerDepartment($rows),
            default      => $this->leaveDetail($rows),
        };

        return [
            'title'    => 'Laporan Cuti',
            'headings' => $headings,
            'rows'     => $data,
            'summary'  => [
                'Total pengajuan'  => $rows->count(),
                'Total hari kerja' => $rows->sum('total_days'),
            ],
        ];
    }

    private function leaveDetail(Collection $rows): array
    {
        $headings = ['NIK', 'Nama', 'Departemen', 'Jenis Cuti', 'Tanggal Mulai', 'Tanggal Selesai', 'Hari Kerja', 'Status'];

        $data = $rows->map(fn ($r) => [
            $r->user->employee_no,
            $r->user->name,
            $r->user->department?->name ?? '-',
            $r->leavetype->name,
            $r->start_date->format('d-m-Y'),
            $r->end_date->format('d-m-Y'),
            $r->total_days,
            self::STATUS_LABELS[$r->status] ?? $r->status,
        ])->all();

        return [$headings, $data];
    }

    private function leavePerEmployee(Collection $rows): array
    {
        $headings = ['NIK', 'Nama', 'Departemen', 'Jumlah Pengajuan', 'Total Hari Kerja', 'Rincian per Jenis'];

        $data = $rows->groupBy('user_id')->map(function (Collection $items) {
            $user = $items->first()->user;

            $breakdown = $items->groupBy(fn ($r) => $r->leavetype->name)
                ->map(fn ($group, $name) => $name . ': ' . $group->sum('total_days') . ' hari')
                ->implode('; ');

            return [
                $user->employee_no,
                $user->name,
                $user->department?->name ?? '-',
                $items->count(),
                $items->sum('total_days'),
                $breakdown,
            ];
        })->sortBy(fn ($row) => $row[1])->values()->all();

        return [$headings, $data];
    }

    private function leavePerDepartment(Collection $rows): array
    {
        $headings = ['Departemen', 'Jumlah Karyawan', 'Jumlah Pengajuan', 'Total Hari Kerja'];

        $data = $rows->groupBy(fn ($r) => $r->user->department?->name ?? 'Tanpa departemen')
            ->map(fn ($items, $department) => [
                $department,
                $items->pluck('user_id')->unique()->count(),
                $items->count(),
                $items->sum('total_days'),
            ])
            ->sortKeys()->values()->all();

        return [$headings, $data];
    }

    // ---------------------------------------------------------------- IZIN

    public function permissionReport(array $f): array
    {
        $rows = PermissionRequest::with('user.department')
            ->whereDate('permission_date', '>=', $f['start'])
            ->whereDate('permission_date', '<=', $f['end'])
            ->when($f['status'] !== 'all', fn ($q) => $q->where('status', $f['status']))
            ->whereHas('user', fn ($u) => $this->filterUser($u, $f))
            ->orderBy('permission_date')
            ->orderBy('start_time')
            ->get();

        [$headings, $data] = match ($f['group']) {
            'karyawan'   => $this->permissionPerEmployee($rows),
            'departemen' => $this->permissionPerDepartment($rows),
            default      => $this->permissionDetail($rows),
        };

        return [
            'title'    => 'Laporan Izin',
            'headings' => $headings,
            'rows'     => $data,
            'summary'  => [
                'Total pengajuan'    => $rows->count(),
                'Total durasi (jam)' => $this->hours($rows),
            ],
        ];
    }

    private function permissionDetail(Collection $rows): array
    {
        $headings = ['NIK', 'Nama', 'Departemen', 'Tanggal', 'Jam Mulai', 'Jam Selesai', 'Durasi (jam)', 'Status'];

        $data = $rows->map(fn ($r) => [
            $r->user->employee_no,
            $r->user->name,
            $r->user->department?->name ?? '-',
            $r->permission_date->format('d-m-Y'),
            substr($r->start_time, 0, 5),
            substr($r->end_time, 0, 5),
            round($this->minutes($r) / 60, 1),
            self::STATUS_LABELS[$r->status] ?? $r->status,
        ])->all();

        return [$headings, $data];
    }

    private function permissionPerEmployee(Collection $rows): array
    {
        $headings = ['NIK', 'Nama', 'Departemen', 'Jumlah Pengajuan', 'Total Durasi (jam)'];

        $data = $rows->groupBy('user_id')->map(function (Collection $items) {
            $user = $items->first()->user;

            return [
                $user->employee_no,
                $user->name,
                $user->department?->name ?? '-',
                $items->count(),
                $this->hours($items),
            ];
        })->sortBy(fn ($row) => $row[1])->values()->all();

        return [$headings, $data];
    }

    private function permissionPerDepartment(Collection $rows): array
    {
        $headings = ['Departemen', 'Jumlah Karyawan', 'Jumlah Pengajuan', 'Total Durasi (jam)'];

        $data = $rows->groupBy(fn ($r) => $r->user->department?->name ?? 'Tanpa departemen')
            ->map(fn ($items, $department) => [
                $department,
                $items->pluck('user_id')->unique()->count(),
                $items->count(),
                $this->hours($items),
            ])
            ->sortKeys()->values()->all();

        return [$headings, $data];
    }

    // ------------------------------------------------------------- HELPERS

    private function filterUser($query, array $f)
    {
        return $query
            ->when($f['department_id'], fn ($u) => $u->where('department_id', $f['department_id']))
            ->when($f['q'], fn ($u) => $u->where(
                fn ($w) => $w->where('name', 'like', "%{$f['q']}%")
                             ->orWhere('employee_no', 'like', "%{$f['q']}%")
            ));
    }

    private function minutes(PermissionRequest $request): int
    {
        return Carbon::parse($request->start_time)->diffInMinutes(Carbon::parse($request->end_time));
    }

    /** Jumlahkan dalam menit dulu, baru dibulatkan, supaya total tidak melenceng. */
    private function hours(Collection $items): float
    {
        return round($items->sum(fn ($r) => $this->minutes($r)) / 60, 1);
    }
}
