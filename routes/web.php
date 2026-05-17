<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\EquipmentController;

use App\Http\Controllers\Web\AuthController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'resetPassword'])->name('password.update');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::resource('equipments', EquipmentController::class);
    Route::resource('bookings', \App\Http\Controllers\Web\BookingController::class);
});

Route::middleware('auth')->prefix('member')->group(function () {
    Route::get('/', [\App\Http\Controllers\Web\MemberController::class, 'index'])->name('member.index');
    Route::post('/bookings', [\App\Http\Controllers\Web\MemberController::class, 'storeBooking'])->name('member.bookings.store');
});
