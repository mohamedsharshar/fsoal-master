<?php

use Illuminate\Support\Facades\Route;
use Modules\Adminpanel\Http\Controllers\AdminpanelController;
use Modules\Userauth\Http\Controllers\UserauthController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('adminpanels', AdminpanelController::class)->names('adminpanel');
});
