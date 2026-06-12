<?php

use Illuminate\Support\Facades\Route;
use Modules\Community\Filament\Clusters\Community;
use Modules\Community\Http\Controllers\CommunityController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('community', CommunityController::class)->names('community');
});
