<?php

use App\Http\Controllers\Api\PerawatanArmadaController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('perawatan-armada', PerawatanArmadaController::class);
});
