<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class GoogleController extends Controller
{
    // الخطوة 1: التوجيه إلى Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // الخطوة 2: استقبال الرد من Google
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // شوف لو المستخدم موجود أو أنشئه
            $user = User::updateOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'name' => $googleUser->getName(),
                    'google_id' => $googleUser->getId(),
                    'password' => bcrypt(str()->random(16)),
                    'status' => 'active', // لأن حساب Gmail موثوق تلقائياً
                ]
            );

            Auth::login($user);

            return redirect('/home')->with('message', 'تم تسجيل الدخول بحساب Gmail بنجاح');
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'حدث خطأ أثناء تسجيل الدخول');
        }
    }
}
