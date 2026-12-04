<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\PasswordController;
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

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index');

    // Account Management
    Route::resource('accounts', AccountController::class);

    // User Change Password
    Route::get('/change-password', [PasswordController::class, 'edit'])
        ->name('password.edit');

    Route::put('/change-password', [PasswordController::class, 'update'])
        ->name('password.update');

    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');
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
