<?php

use Illuminate\Support\Facades\Route;
use Modules\Userauth\Http\Controllers\UserauthController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('userauths', UserauthController::class)->names('userauth');
});
