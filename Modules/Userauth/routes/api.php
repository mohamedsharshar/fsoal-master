<?php

use Illuminate\Support\Facades\Route;
use Modules\Userauth\Http\Controllers\UserauthController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('userauths', UserauthController::class)->names('userauth');
});
