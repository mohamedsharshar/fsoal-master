<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Modules\Auth\Livewire\Auth\PasswordReset;
use Modules\Site\Http\Controllers\Admin\Auth\LoginController;
use Modules\Site\Http\Controllers\Admin\Auth\RegisterController;
use Modules\Site\Http\Controllers\SiteController;
use Modules\Site\Livewire\Site\Classes\Details;
use Modules\Site\Livewire\Site\Classes\Index as ClassesIndex;
use Modules\Site\Livewire\Site\Payments\Index as PaymentIndex;
use Modules\Site\Livewire\Site\FindTeacher\FindTeacher;
use Modules\Site\Livewire\Site\SubscriptionPlans\SitePlans;
use Modules\Site\Livewire\Site\Home\Home;
use Modules\Site\Livewire\Site\Teacher\TeacherDetail;
use App\Http\Controllers\TelrController;
use Modules\Site\Livewire\Site\Home\AboutUS;
use Modules\Site\Livewire\Site\Home\ContactUs;
use Modules\Site\Livewire\Site\Home\ContactUspage;
use Modules\Site\Livewire\Site\StaticPages\StaticPages;

// Route::middleware('web')->group(function () {
//     Route::post('student-register', [RegisterController::class, 'register'])->name('student.register');
//     Route::get('email/verify', [RegisterController::class, 'showVerificationForm'])->name('verification.notice');
//     Route::post('email/verify', [RegisterController::class, 'verifyEmail'])->name('verification.verify');
// Route::post('/student/register', [RegisterController::class, 'register'])->name('student.register');
// Route::post('/student/verify-otp', [RegisterController::class, 'verifyEmail'])->name('student.verify-otp');
// Route::post('/student/resend-otp', [RegisterController::class, 'resendOtp'])->name('student.resend-otp');
// });
// Route::get('student-login', [LoginController::class, 'showLoginForm'])->name('student.login');
// Route::post('student-logout', [LoginController::class, 'logout'])->name('student.logout');
// Route::post('email/resend', [RegisterController::class, 'resendOtp'])->name('verification.resend');

Route::get('/', Home::class)->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('sites', SiteController::class)->names('site');
});

Route::post('/newsletter', [Home::class, 'newsletter'])->name('newsletter.store');

// Route::get('/', [SiteController::class, 'index'])->name('home');

Route::get('/verify-password-callback/{token}', PasswordReset::class)
    ->name('password_reset');


Route::get('/find-teacher', FindTeacher::class)->name('find-teacher');
Route::get('/site-plans', SitePlans::class)->name('subscription-plans');
Route::get('/find-teacher',FindTeacher::class)->name('find-teacher');
Route::get('/teacher-details/{id}',TeacherDetail::class)->name('teacher-details');
Route::get('/site-plans',SitePlans::class)->name('subscription-plans');
Route::get('/class-details/{id}', Details::class)->name('class-details');

Route::get('classes', ClassesIndex::class)->name('classes.index');
Route::get('static-pages/{type}', StaticPages::class)->name('static-pages');
Route::get('/contact_us', ContactUspage::class)->name('contact_us');
Route::get('/about_us', AboutUS::class)->name('about_us');

Route::get('payments/{type}/{id}', PaymentIndex::class)->name('payments.index')->middleware('auth');





Route::get('lang/{lang}', function ($lang) {
    $availableLocales = ['en', 'ar'];

    if (!in_array($lang, $availableLocales)) {
        abort(404);
    }

    session()->put('locale', $lang);
    Cookie::queue('locale', $lang, 43200);

    return redirect()->back();
})->name('lang_switch');
