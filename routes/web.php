<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ScholarshipApplicationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('scholarships.index');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('scholarships', ScholarshipApplicationController::class)
        ->parameters(['scholarships' => 'scholarship']);

    Route::patch('scholarships/{scholarship}/status', [ScholarshipApplicationController::class, 'updateStatus'])
        ->name('scholarships.update-status');
});
