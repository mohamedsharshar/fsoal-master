<?php

use Illuminate\Support\Facades\Route;
use Modules\Booking\Http\Controllers\BookingController;
use Modules\Userauth\Http\Controllers\UserauthController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('bookings', BookingController::class)->names('booking');
});
