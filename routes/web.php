<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\PerawatanArmadaController;
use App\Http\Controllers\RakController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.proses');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin,staff'])->group(function (): void {
    // Modul Rak
    Route::get('/rak', [RakController::class, 'daftar'])->name('rak.index');
    Route::get('/rak/create', [RakController::class, 'create'])->name('rak.create');
    Route::post('/rak', [RakController::class, 'store'])->name('rak.store');
    Route::get('/rak/{id}/edit', [RakController::class, 'edit'])->name('rak.edit');
    Route::put('/rak/{id}', [RakController::class, 'update'])->name('rak.update');

    // Modul Vendor
    Route::resource('vendors', VendorController::class)->except('destroy');

    // Modul Armada
    Route::get('/armada', fn () => view('armada.dashboard'))->name('armada.index');
    Route::get('/perawatan', [PerawatanArmadaController::class, 'index'])->name('perawatan.index');
    Route::get('/perawatan/create', [PerawatanArmadaController::class, 'create'])->name('perawatan.create');
    Route::post('/perawatan', [PerawatanArmadaController::class, 'store'])->name('perawatan.store');
    Route::get('/perawatan/{id}/edit', [PerawatanArmadaController::class, 'edit'])->whereNumber('id')->name('perawatan.edit');
    Route::put('/perawatan/{id}', [PerawatanArmadaController::class, 'update'])->whereNumber('id')->name('perawatan.update');

    // Modul Katalog
    Route::resource('katalog', KatalogController::class)->except('destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function (): void {
    Route::delete('/rak/{id}', [RakController::class, 'destroy'])->name('rak.destroy');
    Route::delete('/vendors/{vendor}', [VendorController::class, 'destroy'])->name('vendors.destroy');
    Route::delete('/perawatan/{id}', [PerawatanArmadaController::class, 'destroy'])->whereNumber('id')->name('perawatan.destroy');
    Route::delete('/katalog/{katalog}', [KatalogController::class, 'destroy'])->name('katalog.destroy');
});
