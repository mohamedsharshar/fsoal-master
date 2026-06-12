<?php

use Illuminate\Support\Facades\Route;
use Modules\Userprofile\Http\Controllers\UserprofileController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('userprofiles', UserprofileController::class)->names('userprofile');
});
