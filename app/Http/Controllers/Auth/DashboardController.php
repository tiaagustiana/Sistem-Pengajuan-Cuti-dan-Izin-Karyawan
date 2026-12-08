<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        return auth()->user()->isHrd()
            ? redirect()->route('hrd.dashboard')
            : redirect()->route('karyawan.dashboard');
    }
}
