<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserController;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Public QR verification route
Route::get('/verify/{token}', [LeaveRequestController::class, 'verify'])->name('leave-requests.verify');

Auth::routes(['register' => false]);

Route::middleware(['auth', 'active'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/home', [DashboardController::class, 'index'])->name('home');

    // Leave Requests
    Route::get('/leave-requests/calculate-days', [LeaveRequestController::class, 'calculateDays'])->name('leave-requests.calculate-days');
    Route::post('/leave-requests/{leaveRequest}/approve', [LeaveRequestController::class, 'approve'])->name('leave-requests.approve');
    Route::post('/leave-requests/{leaveRequest}/reject', [LeaveRequestController::class, 'reject'])->name('leave-requests.reject');
    Route::post('/leave-requests/{leaveRequest}/return', [LeaveRequestController::class, 'returnForCorrection'])->name('leave-requests.return');
    Route::get('/leave-requests/{leaveRequest}/pdf', [LeaveRequestController::class, 'generatePdf'])->name('leave-requests.pdf');
    Route::resource('leave-requests', LeaveRequestController::class);

    // Admin routes
    Route::middleware(['role:super_admin|admin_rh|agent_rh|chef_rh'])->group(function () {
        Route::resource('employees', EmployeeController::class);
        Route::resource('departments', DepartmentController::class);
        Route::resource('leave-types', LeaveTypeController::class);
        Route::resource('holidays', HolidayController::class);
    });

    Route::middleware(['role:super_admin|admin_rh'])->group(function () {
        Route::resource('users', UserController::class);
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
    });
});
