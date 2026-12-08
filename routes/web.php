<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\DashboardController;
use App\Http\Controllers\Karyawan\DashboardController as KaryawanDashboardController;
use App\Http\Controllers\HRD\DashboardController as HrdDashboardController;
use App\Http\Controllers\Karyawan\LeaveRequestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Karyawan\PermissionRequestController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HRD\LeaveApprovalController;
use App\Http\Controllers\HRD\PermissionApprovalController;
use App\Http\Controllers\HRD\DepartmentController;
use App\Http\Controllers\HRD\EmployeeController;
use App\Http\Controllers\HRD\LeaveTypeController;
use App\Http\Controllers\HRD\LeaveBalanceController;
use App\Http\Controllers\HRD\ReportController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', fn () => redirect()->route('dashboard'));

// Hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])
        ->middleware('throttle:5,1')   // maksimal 5 percobaan per menit
        ->name('login.store');
});

// Semua user yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/test-ui', function () {
        return redirect()->route('dashboard')->with('success', 'Flash message berfungsi.');
    });
});

// Profil: dipakai HRD dan karyawan
Route::middleware(['auth', 'role:hrd,karyawan'])->group(function () {
    Route::get('profil', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::put('profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');
});

// Area HRD
Route::middleware(['auth', 'role:hrd'])
    ->prefix('hrd')->name('hrd.')
    ->group(function () {
        Route::get('/dashboard', [HrdDashboardController::class, 'index'])->name('dashboard');

        // Persetujuan cuti
        Route::get('cuti', [LeaveApprovalController::class, 'index'])->name('cuti.index');
        Route::get('cuti/{leaveRequest}', [LeaveApprovalController::class, 'show'])->name('cuti.show');
        Route::post('cuti/{leaveRequest}/setujui', [LeaveApprovalController::class, 'approve'])->name('cuti.approve');
        Route::post('cuti/{leaveRequest}/tolak', [LeaveApprovalController::class, 'reject'])->name('cuti.reject');
        Route::post('cuti/{leaveRequest}/batalkan', [LeaveApprovalController::class, 'revoke'])->name('cuti.revoke');
        Route::get('cuti/{leaveRequest}/lampiran', [LeaveApprovalController::class, 'attachment'])->name('cuti.attachment');

        // Persetujuan izin
        Route::get('izin', [PermissionApprovalController::class, 'index'])->name('izin.index');
        Route::get('izin/{permissionRequest}', [PermissionApprovalController::class, 'show'])->name('izin.show');
        Route::post('izin/{permissionRequest}/setujui', [PermissionApprovalController::class, 'approve'])->name('izin.approve');
        Route::post('izin/{permissionRequest}/tolak', [PermissionApprovalController::class, 'reject'])->name('izin.reject');
        Route::get('izin/{permissionRequest}/lampiran', [PermissionApprovalController::class, 'attachment'])->name('izin.attachment');


        Route::resource('departemen', DepartmentController::class)
            ->parameters(['departemen' => 'department'])
            ->except(['show']);

        Route::resource('jenis-cuti', LeaveTypeController::class)
            ->parameters(['jenis-cuti' => 'leaveType'])
            ->except(['show']);

        Route::resource('karyawan', EmployeeController::class)
            ->parameters(['karyawan' => 'employee'])
            ->except(['show']);

        Route::patch('karyawan/{employee}/status', [EmployeeController::class, 'toggleStatus'])->name('karyawan.status');
        Route::post('karyawan/{employee}/reset-password', [EmployeeController::class, 'resetPassword'])->name('karyawan.reset-password');

        // Kelola Saldo
        Route::get('saldo', [LeaveBalanceController::class, 'index'])->name('saldo.index');
        Route::post('saldo/generate', [LeaveBalanceController::class, 'generate'])->name('saldo.generate');
        Route::get('saldo/{leaveBalance}', [LeaveBalanceController::class, 'edit'])->name('saldo.edit');
        Route::put('saldo/{leaveBalance}', [LeaveBalanceController::class, 'update'])->name('saldo.update');

        // Laporan
        Route::get('laporan', [ReportController::class, 'index'])->name('laporan.index');
        Route::get('laporan/export/pdf', [ReportController::class, 'export'])->name('laporan.export');
    });

// Area Karyawan
Route::middleware(['auth', 'role:karyawan'])
    ->prefix('karyawan')->name('karyawan.')
    ->group(function () {
        Route::get('/dashboard', [KaryawanDashboardController::class, 'index'])->name('dashboard');
        Route::resource('cuti', LeaveRequestController::class)
                ->parameters(['cuti' => 'leaveRequest'])
                ->only(['index', 'create', 'store', 'show', 'edit', 'update']);

    Route::patch('cuti/{leaveRequest}/batal', [LeaveRequestController::class, 'cancel'])->name('cuti.cancel');
    Route::get('cuti/{leaveRequest}/lampiran', [LeaveRequestController::class, 'attachment'])->name('cuti.attachment');

    Route::resource('izin', PermissionRequestController::class)
                ->parameters(['izin' => 'permissionRequest'])
                ->only(['index', 'create', 'store', 'show', 'edit', 'update']);

    Route::patch('izin/{permissionRequest}/batal', [PermissionRequestController::class, 'cancel'])->name('izin.cancel');
    Route::get('izin/{permissionRequest}/lampiran', [PermissionRequestController::class, 'attachment'])->name('izin.attachment');
    });
