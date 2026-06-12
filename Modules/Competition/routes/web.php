<?php

use Illuminate\Support\Facades\Route;
use Modules\Competition\Http\Controllers\CompetitionController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('competitions', CompetitionController::class)->names('competition');
});
