<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EnergyController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:8,1');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->middleware('throttle:6,1');
    Route::get('/otp', [AuthController::class, 'showOtp'])->name('otp');
    Route::post('/otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:10,1');
    Route::post('/otp/reenviar', [AuthController::class, 'resendOtp'])->name('otp.resend')->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [EnergyController::class, 'index'])->name('energy');
    Route::post('/guardar', [EnergyController::class, 'update'])->name('energy.save');
    Route::post('/salir', [AuthController::class, 'logout'])->name('logout');
});
