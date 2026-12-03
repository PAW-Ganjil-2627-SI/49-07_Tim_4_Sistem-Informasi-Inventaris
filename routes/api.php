<?php

use App\Http\Controllers\Api\KatalogApiController;
use App\Http\Controllers\Api\PerawatanArmadaController as ApiPerawatanArmadaController;
use App\Http\Controllers\Api\RakController as ApiRakController;
use App\Http\Controllers\Api\VendorController as ApiVendorController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function (): void {
    Route::apiResource('rak', ApiRakController::class);
    Route::apiResource('vendors', ApiVendorController::class);
    Route::apiResource('perawatan-armada', ApiPerawatanArmadaController::class)
        ->parameters(['perawatan-armada' => 'perawatanArmada']);
    Route::apiResource('katalog', KatalogApiController::class);
});
