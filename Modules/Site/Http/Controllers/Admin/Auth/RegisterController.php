<?php

namespace Modules\Site\Http\Controllers\Admin\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Exception;
use DateTime;
use Illuminate\Routing\Controller;
use Modules\Student\Emails\OtpVerificationMail;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/student/dashboard';

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'full_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'date_of_birth' => 'required|date|before:today',
            'stage_id' => 'required|exists:stages,id',
            'curriculum_id' => 'required|exists:curriculums,id',
            'gender' => 'nullable|in:male,female',
        ], [
            'full_name.required' => 'الاسم الكامل مطلوب',
            'full_name.max' => 'الاسم الكامل لا يجب أن يزيد عن 255 حرف',
            'email.required' => 'البريد الإلكتروني مطلوب',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة',
            'email.unique' => 'هذا البريد الإلكتروني مستخدم بالفعل',
            'password.required' => 'كلمة المرور مطلوبة',
            'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل',
            'date_of_birth.required' => 'تاريخ الميلاد مطلوب',
            'date_of_birth.date' => 'تاريخ الميلاد غير صحيح',
            'date_of_birth.before' => 'تاريخ الميلاد يجب أن يكون قبل اليوم الحالي',
            'stage_id.required' => 'الصف الدراسي مطلوب',
            'stage_id.exists' => 'الصف الدراسي غير موجود',
            'curriculum_id.required' => 'المنهج الدراسي مطلوب',
            'curriculum_id.exists' => 'المنهج الدراسي غير موجود',
            'gender.in' => 'النوع يجب أن يكون ذكر أو أنثى'
        ]);
    }

    protected function create(array $data)
    {
        $otp = rand(100000, 999999);

        return User::create([
            'name' => $data['full_name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'date_of_birth' => $data['date_of_birth'],
            'stage_id' => $data['stage_id'],
            'curriculum_id' => $data['curriculum_id'],
            'gender' => $data['gender'] ?? null,
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(30),
            'verification_status' => 'pending',
            'type' => 'student',
            'role_id' => 4
        ]);
    }

    public function register(Request $request)
    {
        try {

            $validator = $this->validator($request->all());

            if ($validator->fails()) {

                if ($request->ajax()) {
                    return response()->json([
                        'status' => 422,
                        'success' => false,
                        'errors' => $validator->errors()
                    ], 422);
                }

            }

            try {
                $dob = new DateTime($request->date_of_birth);
                $today = new DateTime();
                $age = $today->diff($dob)->y;

                if ($age < 8) {
                    Log::info('Registration rejected - underage', [
                        'email' => $request->email,
                        'age' => $age
                    ]);

                    if ($request->ajax()) {
                        return response()->json([
                            'status' => 422,
                            'success' => false,
                            'errors' => [
                                'date_of_birth' => ['يجب أن يكون عمرك ٨ سنوات على الأقل للتسجيل بشكل مستقل. يُرجى التسجيل برفقة أحد الوالدين/الوصي.']
                            ]
                        ], 422);
                    }
                }
            } catch (Exception $e) {

                if ($request->ajax()) {
                    return response()->json([
                        'status' => 422,
                        'success' => false,
                        'errors' => [
                            'date_of_birth' => ['تاريخ الميلاد غير صحيح']
                        ]
                    ], 422);
                }

            }

            try {
                $user = $this->create($request->all());

                event(new Registered($user));

            } catch (Exception $e) {

                if ($request->ajax()) {
                    return response()->json([
                        'status' => 500,
                        'success' => false,
                        'errors' => [
                            'general' => ['حدث خطأ أثناء إنشاء الحساب. يرجى المحاولة مرة أخرى.']
                        ]
                    ], 500);
                }

            }

            try {
                Mail::to($user->email)->send(new OtpVerificationMail($user, $user->otp));
            } catch (Exception $e) {

                $user->delete();

                if ($request->ajax()) {
                    return response()->json([
                        'status' => 500,
                        'success' => false,
                        'errors' => [
                            'email' => ['حدث خطأ أثناء إرسال رمز التحقق. يرجى التأكد من صحة بريدك الإلكتروني والمحاولة مرة أخرى.']
                        ]
                    ], 500);
                }

            }

            session()->put([
                'email' => $user->email,
                'pending_verification' => true,
                'user_id' => $user->id,
                'verification_started_at' => now()
            ]);


            if ($request->ajax()) {
                return response()->json([
                    'status' => 200,
                    'success' => true,
                    'email' => $user->email,
                    'message' => 'تم إنشاء الحساب بنجاح. يرجى التحقق من بريدك الإلكتروني لإكمال التسجيل.'
                ]);
            }


        } catch (Exception $e) {

            if ($request->ajax()) {
                return response()->json([
                    'status' => 500,
                    'success' => false,
                    'errors' => [
                        'general' => ['حدث خطأ غير متوقع. يرجى المحاولة مرة أخرى لاحقاً.']
                    ]
                ], 500);
            }
        }
    }

    public function verifyEmail(Request $request)
    {
        try {

            if (!session('email') || !session('pending_verification') || !session('user_id')) {

                if ($request->ajax()) {
                    return response()->json([
                        'status' => 422,
                        'success' => false,
                        'errors' => [
                            'session' => ['جلسة التحقق غير صالحة. يرجى التسجيل مرة أخرى.']
                        ]
                    ], 422);
                }

                return redirect()->back()->with('error', 'جلسة التحقق غير صالحة. يرجى التسجيل مرة أخرى.');
            }

            $otpString = '';
            if (is_array($request->otp)) {
                $otpString = implode('', $request->otp);
            } else {
                $otpString = $request->otp;
            }

            $validator = Validator::make([
                'otp' => $otpString,
                'email' => $request->email
            ], [
                'otp' => 'required|numeric|digits:6',
                'email' => 'required|email'
            ], [
                'otp.required' => 'رمز التحقق مطلوب',
                'otp.numeric' => 'رمز التحقق يجب أن يكون رقماً',
                'otp.digits' => 'رمز التحقق يجب أن يكون 6 أرقام',
                'email.required' => 'البريد الإلكتروني مطلوب',
                'email.email' => 'صيغة البريد الإلكتروني غير صحيحة'
            ]);

            if ($validator->fails()) {

                if ($request->ajax()) {
                    return response()->json([
                        'status' => 422,
                        'success' => false,
                        'errors' => $validator->errors()
                    ], 422);
                }

                return redirect()->back()->withErrors($validator);
            }

            $user = User::where('email', $request->email)
                ->where('otp', $otpString)
                ->where('otp_expires_at', '>', now())
                ->first();

            if (!$user) {

                if ($request->ajax()) {
                    return response()->json([
                        'status' => 422,
                        'success' => false,
                        'errors' => [
                            'otp' => ['رمز التحقق غير صالح أو منتهي الصلاحية.']
                        ]
                    ], 422);
                }

            }

            $user->status = 'active';
            $user->email_verified_at = now();
            $user->otp = null;
            $user->otp_expires_at = null;
            $user->verification_status = 'complete';
            $user->save();


            session()->forget(['email', 'pending_verification', 'user_id', 'verification_started_at']);

            auth('web')->login($user);

            if ($request->ajax()) {
                return response()->json([
                    'status' => 200,
                    'success' => true,
                    'redirect' => $this->redirectPath(),
                    'message' => 'تم التحقق من بريدك الإلكتروني بنجاح.'
                ]);
            }


        } catch (Exception $e) {

            if ($request->ajax()) {
                return response()->json([
                    'status' => 500,
                    'success' => false,
                    'errors' => [
                        'general' => ['حدث خطأ أثناء التحقق. يرجى المحاولة مرة أخرى.']
                    ]
                ], 500);
            }

        }
    }

    public function resendOtp(Request $request)
    {
        try {

            if (!session('email') || !session('pending_verification') || !session('user_id')) {
                if ($request->ajax()) {
                    return response()->json([
                        'status' => 422,
                        'success' => false,
                        'errors' => [
                            'session' => ['جلسة التحقق غير صالحة. يرجى التسجيل مرة أخرى.']
                        ]
                    ], 422);
                }

            }

            $user = User::where('email', session('email'))
                ->where('id', session('user_id'))
                ->where('verification_status', 'pending')
                ->first();

            if (!$user) {
                session()->forget(['email', 'pending_verification', 'user_id', 'verification_started_at']);

                if ($request->ajax()) {
                    return response()->json([
                        'status' => 422,
                        'success' => false,
                        'errors' => [
                            'user' => ['المستخدم غير موجود.']
                        ]
                    ], 422);
                }

            }

            if ($user->updated_at && now()->diffInSeconds($user->updated_at) < 60) {
                if ($request->ajax()) {
                    return response()->json([
                        'status' => 422,
                        'success' => false,
                        'errors' => [
                            'rate_limit' => ['يرجى الانتظار دقيقة واحدة قبل طلب رمز جديد.']
                        ]
                    ], 422);
                }

            }

            $otp = rand(100000, 999999);
            $user->update([
                'otp' => $otp,
                'otp_expires_at' => now()->addMinutes(30)
            ]);

            try {
                Mail::to($user->email)->send(new OtpVerificationMail($user, $otp));


            } catch (Exception $e) {

                if ($request->ajax()) {
                    return response()->json([
                        'status' => 500,
                        'success' => false,
                        'errors' => [
                            'email' => ['حدث خطأ في إرسال البريد الإلكتروني. يرجى المحاولة لاحقاً.']
                        ]
                    ], 500);
                }

            }

            if ($request->ajax()) {
                return response()->json([
                    'status' => 200,
                    'success' => true,
                    'message' => 'تم إرسال رمز التحقق الجديد إلى بريدك الإلكتروني.'
                ]);
            }


        } catch (Exception $e) {

            if ($request->ajax()) {
                return response()->json([
                    'status' => 500,
                    'success' => false,
                    'errors' => [
                        'general' => ['حدث خطأ غير متوقع. يرجى المحاولة مرة أخرى.']
                    ]
                ], 500);
            }
        }
    }





    

  











}
