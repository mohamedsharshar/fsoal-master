<?php

use Illuminate\Support\Facades\Route;
use Modules\Adminpanel\Http\Controllers\AdminpanelController;
use Modules\Userauth\Http\Controllers\UserauthController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('adminpanels', AdminpanelController::class)->names('adminpanel');
});
