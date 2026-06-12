<?php

use Illuminate\Support\Facades\Route;
use Modules\Userauth\Http\Controllers\UserauthController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('communities', UserauthController::class)->names('community');
});
