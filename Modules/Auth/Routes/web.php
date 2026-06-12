<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Modules\Auth\Http\Controllers\AuthController;
use Modules\Auth\Livewire\Auth\Login;
use Modules\Auth\Livewire\Auth\Notfound;
use Modules\Auth\Livewire\Auth\Register;
use Modules\Auth\Livewire\Auth\Verify;
use Modules\Auth\Livewire\Auth\PasswordRequest;
use Modules\Auth\Livewire\Auth\PasswordReset;
use Modules\Auth\Livewire\Auth\VerifyEmailCallback;
use Modules\Auth\Livewire\Site\ParentRegister;
use Modules\Auth\Livewire\Site\Referlink;
use Modules\Auth\Livewire\Site\StudentLinkLogin;
use Modules\Auth\Livewire\Site\StudentRegister;
use Modules\Auth\Livewire\Site\TeacherLogin;
use Modules\Auth\Livewire\Site\TeacherRegister;
use Modules\Auth\Livewire\Social\GoogleLogin;
use Modules\Auth\Livewire\Social\GoogleLoginCallback;
use Modules\Auth\Livewire\Telr\CancelCallback;
use Modules\Auth\Livewire\Telr\DeclinedCallback;
use Modules\Auth\Livewire\Telr\RechargeWallet;
use Modules\Auth\Livewire\Telr\SuccessCallback;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('auths', AuthController::class)->names('auth');
});


Route::get('/login/{guard}', Login::class)->name('teacher_login');
Route::get('/register/{guard}/{token?}', Register::class)->name('teacher_register');

Route::get('/teacher/signup', TeacherRegister::class)->name('teacher_signup');
Route::get('/student/signup', StudentRegister::class)->name('student_signup');
Route::get('/parent/signup', ParentRegister::class)->name('parent_signup');

Route::get('/verify/{email}', Verify::class)->name('verify');
Route::get('/not-found', Notfound::class)->name('not_found');
//Route::get('/password-request', PasswordRequest::class)->name('password_request');
//Route::get('/verify-email-callback/{token}/{email}', VerifyEmailCallback::class)->name('verify_email_callback');
Route::get('/verify-password-callback/{token}', PasswordReset::class)->name('password_reset');

Route::get('login',function () {
      return redirect()->route('home');
})->name('login');





// Route::get('/login/teacher', TeacherLogin::class)->name('teacher_login');
Route::get('/google-login', GoogleLogin::class)->name('google_login');
Route::get('/googlelogincallback', GoogleLoginCallback::class)->name('google_callback');


Route::get('/referral_link/{code}', Referlink::class)->name('referral_link');
Route::get('/student-invitation/{parent_id}/{child_pin_code}',StudentLinkLogin::class)
->name('student_link_login');





Route::get('/telr/success', SuccessCallback::class)->name('telr.success');
Route::get('/telr/declined', DeclinedCallback::class)->name('telr.declined');
Route::get('/telr/cancelled', CancelCallback::class)->name('telr.cancelled');
Route::get('/telr/recharge-wallet', RechargeWallet::class)->name('recharge_wallet');



Route::get('/logout', function () {
    foreach (array_keys(config('auth.guards')) as $guard) {
        if (Auth::guard($guard)->check()) {
            Auth::guard($guard)->logout();
        }
    }

    if (Auth::check()) {
        Auth::logout();
    }

    session()->invalidate();
    session()->regenerateToken();


    return redirect('/');
})->name('logout');
