<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\FleetController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\SeatController;
use App\Http\Controllers\TripController;
use Illuminate\Support\Facades\Route;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.process');

    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->name('register.process');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {

    // Logout (semua role)
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

    // ==================== ADMIN ====================
    Route::middleware('role:admin')->group(function () {

        // Account Management
        Route::resource('accounts', AccountController::class);
    });

    // ==================== USER ====================
    Route::middleware('role:user')->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard.index');

        // Fleet Management
        Route::resource('fleets', FleetController::class)
            ->except('show');

        // Route Management
        Route::resource('routes', RouteController::class)
            ->except('show');

        // Schedule & Trip
        Route::resource('trips', TripController::class)->except(['show']);

        // Seat Management
        Route::resource('seats', SeatController::class)->except(['show']);

        // Payment Methods
        Route::resource('payment-methods', PaymentMethodController::class)->except('show')
            ->parameters(['payment-methods' => 'paymentMethod']);

        // Booking Management
        Route::resource('bookings', BookingController::class)->except(['show']);
        Route::get('/bookings/{booking}/invoice', [BookingController::class, 'invoice'])->name('bookings.invoice');
        Route::get('/bookings/{booking}/tickets', [BookingController::class, 'tickets'])->name('bookings.tickets');

        // Transaction Report
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
        Route::get('/reports/trips/{trip}', [ReportController::class, 'show'])->name('reports.show');

        // Change Password
        Route::get('/change-password', [PasswordController::class, 'edit'])
            ->name('password.edit');

        Route::put('/change-password', [PasswordController::class, 'update'])
            ->name('password.update');
    });
});

// Language Switcher
Route::get('/language/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['en', 'id']), 404);

    session(['locale' => $locale]);

    return back();
})->name('language.switch');

// Default Redirect
Route::get('/', function () {
    return redirect()->route('login');
});
