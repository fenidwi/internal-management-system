<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/', [MeetingController::class, 'create'])->name('home');
Route::post('/submit-request', [MeetingController::class, 'store'])->name('request.store');

// Halaman Admin (Harus Login & Middleware Admin)
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [MeetingController::class, 'index'])->name('admin.dashboard');
    Route::put('/schedule/{id}', [MeetingController::class, 'updateSchedule'])->name('admin.schedule');
    Route::post('/convert/{id}', [MeetingController::class, 'convertToCustomer'])->name('admin.convert');
});
