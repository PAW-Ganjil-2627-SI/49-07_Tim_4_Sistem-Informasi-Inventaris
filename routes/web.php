<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KatalogController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('login');
});


Route::get('/dashboard', [KatalogController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    Route::middleware(['role:admin,staff'])->group(function () {
        Route::resource('katalog', KatalogController::class)->except(['destroy']);
    });

    Route::delete('/katalog/{katalog}', [KatalogController::class, 'destroy'])
        ->middleware(['role:admin'])
        ->name('katalog.destroy');
});

require __DIR__.'/auth.php';