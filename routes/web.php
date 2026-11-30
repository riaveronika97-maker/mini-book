<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingCancellationController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminVerificationController;
use App\Http\Controllers\Admin\AdminSlotController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Owner\OwnerSettingController;
use App\Http\Controllers\Api\BookingPollingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Customer-facing pages are public. The admin and owner area uses the
| standard Laravel session authentication with role middleware.
|
*/

Route::view('/', 'welcome')->name('home');
Route::get('/jadwal', [ScheduleController::class, 'index'])->name('schedule.index');
Route::get('/booking/create', [BookingController::class, 'create'])->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/success', [BookingController::class, 'success'])->name('booking.success');
Route::get('/cek-booking', [BookingController::class, 'lookup'])->name('booking.lookup');
Route::post('/booking/{code}/cancel', [BookingCancellationController::class, 'cancel'])->name('booking.cancel');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::view('/admin/dashboard', 'admin.dashboard')
    ->middleware('auth')
    ->name('admin.dashboard');

Route::get('/admin/dashboard/daily', [AdminDashboardController::class, 'daily'])
    ->middleware('auth')
    ->name('admin.dashboard.daily');

Route::get('/admin/dashboard/monthly', [AdminDashboardController::class, 'monthly'])
    ->middleware('auth')
    ->name('admin.dashboard.monthly');

Route::get('/admin/verifikasi', [AdminVerificationController::class, 'index'])
    ->middleware('auth')
    ->name('admin.verification.index');

Route::post('/admin/verifikasi/{id}/approve', [AdminVerificationController::class, 'approve'])
    ->middleware('auth')
    ->name('admin.verification.approve');

Route::post('/admin/verifikasi/{id}/reject', [AdminVerificationController::class, 'reject'])
    ->middleware('auth')
    ->name('admin.verification.reject');

Route::get('/admin/slot', [AdminSlotController::class, 'index'])
    ->middleware('auth')
    ->name('admin.slots.index');

Route::post('/admin/slot/{id}', [AdminSlotController::class, 'updateStatus'])
    ->middleware('auth')
    ->name('admin.slots.update');

Route::get('/admin/laporan/pdf', [AdminReportController::class, 'downloadPdf'])
    ->middleware('auth')
    ->name('admin.reports.pdf');

Route::get('/owner/pengaturan', [OwnerSettingController::class, 'index'])
    ->middleware(['auth', 'role:owner'])
    ->name('owner.settings.index');

Route::post('/owner/pengaturan', [OwnerSettingController::class, 'update'])
    ->middleware(['auth', 'role:owner'])
    ->name('owner.settings.update');

Route::get('/api/booking/pending-count', [BookingPollingController::class, 'pendingCount'])
    ->middleware('auth')
    ->name('api.booking.pending-count');

Route::get('/api/booking/{code}/status', [BookingPollingController::class, 'checkStatus'])
    ->name('api.booking.status');
