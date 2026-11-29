<?php

use App\Http\Controllers\Api\VendorController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Routes in this file automatically receive the /api prefix and API
| middleware. These five endpoints implement the CRUD test requested
| for the Vendor module.
|
*/

Route::apiResource('vendors', VendorController::class);
