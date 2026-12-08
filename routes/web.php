<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookingCancellationController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminVerificationController;
use App\Http\Controllers\Admin\AdminSlotController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminPaymentProofController;
use App\Http\Controllers\Owner\OwnerSettingController;
use App\Http\Controllers\Api\BookingPollingController;
use Illuminate\Support\Facades\Auth;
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
Route::post('/booking', [BookingController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('booking.store');
Route::get('/booking/success', [BookingController::class, 'success'])->name('booking.success');
Route::get('/booking/{code}/proof', [BookingController::class, 'showPaymentProof'])
    ->middleware('throttle:30,1')
    ->name('booking.proof');
Route::get('/cek-booking', [BookingController::class, 'lookup'])
    ->middleware('throttle:20,1')
    ->name('booking.lookup');
Route::post('/booking/{code}/cancel', [BookingCancellationController::class, 'cancel'])
    ->middleware('throttle:10,1')
    ->name('booking.cancel');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', function () {
    $user = Auth::user();
    $role = strtolower((string) ($user->role ?? ''));

    if (in_array($role, ['admin', 'owner'], true)) {
        return redirect()->route('admin.dashboard.daily');
    }

    return redirect()->route('home');
})->middleware('auth')->name('dashboard');

// Sensitive Admin & Owner Routes protected by role middleware (admin, owner)
Route::middleware(['auth', 'role:admin,owner'])->group(function () {
    Route::view('/admin/dashboard', 'admin.dashboard')->name('admin.dashboard');
    Route::get('/admin/dashboard/daily', [AdminDashboardController::class, 'daily'])->name('admin.dashboard.daily');
    Route::get('/admin/dashboard/monthly', [AdminDashboardController::class, 'monthly'])->name('admin.dashboard.monthly');
    Route::get('/admin/verifikasi', [AdminVerificationController::class, 'index'])->name('admin.verification.index');
    Route::post('/admin/verifikasi/{id}/approve', [AdminVerificationController::class, 'approve'])->name('admin.verification.approve');
    Route::post('/admin/verifikasi/{id}/reject', [AdminVerificationController::class, 'reject'])->name('admin.verification.reject');
    Route::get('/admin/slot', [AdminSlotController::class, 'index'])->name('admin.slots.index');
    Route::post('/admin/slot/{id}', [AdminSlotController::class, 'updateStatus'])->name('admin.slots.update');
    Route::get('/admin/laporan/pdf', [AdminReportController::class, 'downloadPdf'])->name('admin.reports.pdf');
    Route::get('/admin/booking/{id}/proof', [AdminPaymentProofController::class, 'show'])->name('admin.booking.proof');
    Route::get('/api/booking/pending-count', [BookingPollingController::class, 'pendingCount'])->name('api.booking.pending-count');
});

// Sensitive Owner-only Routes protected by role middleware (owner)
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/owner/pengaturan', [OwnerSettingController::class, 'index'])->name('owner.settings.index');
    Route::post('/owner/pengaturan', [OwnerSettingController::class, 'update'])->name('owner.settings.update');
});

Route::get('/api/booking/{code}/status', [BookingPollingController::class, 'checkStatus'])
    ->name('api.booking.status');