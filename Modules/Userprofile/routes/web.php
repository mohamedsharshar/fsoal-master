<?php

use Illuminate\Support\Facades\Route;
use Modules\Userprofile\Http\Controllers\UserprofileController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('userprofiles', UserprofileController::class)->names('userprofile');
});
