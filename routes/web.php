<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.process');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/menu', function () {
        return view('menu.index');
    })->name('menu');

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
