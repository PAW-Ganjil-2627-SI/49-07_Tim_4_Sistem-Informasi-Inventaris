<?php

use App\Http\Controllers\Api\RakController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('rak', RakController::class);
});