<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SignupController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormationController;

// ------------------------------------------------------------------------
// Page d'accueil (Home)
// ------------------------------------------------------------------------
Route::get('/', function () {
    return view('home');
})->name('home');

// ------------------------------------------------------------------------
// Login
// ------------------------------------------------------------------------
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

// ------------------------------------------------------------------------
// Signup
// ------------------------------------------------------------------------
Route::get('/signup', [SignupController::class, 'create'])->name('signup');
Route::post('/signup', [SignupController::class, 'store'])->name('signup.store');

// ------------------------------------------------------------------------
// Formation — مفتوحة للجميع
// ------------------------------------------------------------------------
Route::get('/formations', [FormationController::class, 'index'])->name('formations');

// ------------------------------------------------------------------------
// Dashboard — محمية بـ auth
// ------------------------------------------------------------------------
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/dashboard/create', [DashboardController::class, 'create'])->name('dashboard.create');
    Route::post('/dashboard', [DashboardController::class, 'store'])->name('dashboard.store');
    Route::get('/dashboard/{id}/edit', [DashboardController::class, 'edit'])->name('dashboard.edit');
    Route::put('/dashboard/{id}', [DashboardController::class, 'update'])->name('dashboard.update');
    Route::delete('/dashboard/{id}', [DashboardController::class, 'destroy'])->name('dashboard.destroy');

});

