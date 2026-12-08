<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Services\LeaveService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(LeaveService $service): View
    {
        $user = auth()->user();
        $year = now()->year;

        $balances     = $user->leaveBalances()->with('leavetype')->where('year', $year)->get();
        $pendingDays  = $service->pendingDaysByType($user, $year);
        $recentLeaves = $user->leaveRequests()->with('leavetype')->latest()->take(5)->get();
        $recentPermissions = $user->permissionRequests()->latest()->take(5)->get();

        return view('karyawan.dashboard', compact('year', 'balances', 'pendingDays', 'recentLeaves', 'recentPermissions'));
    }
}
