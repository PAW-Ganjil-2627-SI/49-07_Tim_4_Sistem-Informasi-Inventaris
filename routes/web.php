<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerawatanArmadaController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('home');



Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'Login'])->name('login.process');
});


Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'Logout'])->name('logout');

    Route::get('/perawatan', [PerawatanArmadaController::class, 'index'])->name('perawatan.index');
    Route::post('/perawatan/store', [PerawatanArmadaController::class, 'store'])->name('perawatan.store');
    Route::post('/perawatan/update/{id}', [PerawatanArmadaController::class, 'update'])->name('perawatan.update');

    Route::get('/perawatan/hapus/{id}', [PerawatanArmadaController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('perawatan.destroy');
});