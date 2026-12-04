<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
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
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index')
        ->middleware('auth');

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
