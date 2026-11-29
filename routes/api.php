<?php

use App\Http\Controllers\Api\KatalogApiController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('katalog', KatalogApiController::class);
});