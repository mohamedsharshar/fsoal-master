<?php

namespace Modules\Auth\Livewire\Site;

use App\Models\Curriculum;
use App\Models\Stage;
use App\Models\User;
use App\Models\UserCurriculumSubject;
use App\Models\Verification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Component;
use Modules\Auth\Emails\VerifyUserMail;
use Modules\Auth\Emails\WelcomeUserMail;
use Modules\Student\Emails\OtpVerificationMail;

class StudentRegister extends Component
{
    public $full_name, $email, $password, $date_of_birth, $stage_id, $curriculum_id, $gender;
    public $curriculums;
    public $stages;

    public $showVerification = false;
    public $verificationCodeDigits = ['', '', '', '', '', ''];
    public $otp = '';
    public $studentId;
    public $isFormValid = false;

    // Timer properties
    public $time_remaining = 120;
    public $count = 3;
    public $maxResendAttempts = 3;

    public $name,$inputstatus=null;

protected function rules()
{
    return [
        'full_name'      => 'required|string|max:255',
        'email'          => 'required|email|unique:users,email',
        'password'       => [
            'required',
            'min:8',
            'max:30',
            'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@#$%^&*()_+\-=\[\]{}|;:\'",.<>\/?\\!])[A-Za-z\d@#$%^&*()_+\-=\[\]{}|;:\'",.<>\/?\\!]+$/',
        ],
        'date_of_birth'  => 'required|date|before_or_equal:' . now()->subYears(8)->toDateString(),
        'stage_id'       => 'required|exists:stages,id',
        'curriculum_id'  => 'required|exists:curriculums,id',
        'gender'         => 'nullable|in:male,female',
    ];
}


public function messages()
{
    return [
        'full_name.required'     => __('auth.full_name.required'),
        'full_name.string'       => __('auth.full_name.string'),
        'full_name.max'          => __('auth.full_name.max'),

        'email.required'         => __('auth.email.required'),
        'email.email'            => __('auth.email.email'),
        'email.unique'           => __('auth.email.unique'),

        'password.required'      => __('auth.password.required'),
        'password.min'           => __('auth.password.min'),
        'password.max'           => __('auth.password.max'),
        'password.regex'         => __('auth.password.regex'),

        'date_of_birth.required' => __('auth.date_of_birth.required'),
        'date_of_birth.date'     => __('auth.date_of_birth.date'),
        'date_of_birth.before'   => __('auth.date_of_birth.before'),

        'stage_id.required'      => __('auth.stage_id.required'),
        'stage_id.exists'        => __('auth.stage_id.exists'),

        'curriculum_id.required' => __('auth.curriculum_id.required'),
        'curriculum_id.exists'   => __('auth.curriculum_id.exists'),

        'gender.in'              => __('auth.gender.in'),
    ];
}
    public function mount($email=null,$name=null,$inputstatus=null,$google_id=null,$facebook_id=null){
         if($email){ $this->email=$email; }
         if($name){ $this->name=$name; }
         if($inputstatus){ $this->inputstatus=$inputstatus; }

        $this->stages = Stage::where(['deleted_at'=>null,'status'=>1])->get();
        $this->curriculums = Curriculum::where(['deleted_at'=>null,'status'=>1])->get();

        if (session()->has('otp_time_remaining')) {
            $this->time_remaining = session('otp_time_remaining'); 
        }
        if (session()->has('otp_resend_count')) {
            $this->count = session('otp_resend_count');
        }
    }

    public function render()
    {
        $this->checkFormValidity();
        return view('auth::livewire.site.student-signup')
            ->layout('site::livewire.site.layouts.app');
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
        $this->checkFormValidity();

        if ($propertyName === 'date_of_birth' && $this->date_of_birth) {
            $this->checkAgeValidation();
        }

        if (str_starts_with($propertyName, 'verificationCodeDigits.')) {
            $this->otp = implode('', $this->verificationCodeDigits);
        }
    }

    public function checkAgeValidation()
    {
        $dob = Carbon::parse($this->date_of_birth);
        $age = $dob->diffInYears(Carbon::now());

        if ($age < 8) {
            $this->addError('date_of_birth', 'يجب أن يكون عمرك 8 سنوات على الأقل للتسجيل بمفردك.');
            $this->isFormValid = false;
            return false;
        }

        return true;
    }

    public function checkFormValidity()
    {
        try {
            $this->validate();
            $this->isFormValid = true;
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->isFormValid = false;
        }
    }

    public function register()
    {
        $this->validate();

        if (!$this->checkAgeValidation()) {
            return;
        }

        $student = User::create([
            'name' => $this->full_name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'date_of_birth' => $this->date_of_birth,
            'gender' => $this->gender,
            'role_id' => 4,
            'register_steps' => 1,
            'status'=>'pending'
        ]);

        $this->studentId = $student->id;

        UserCurriculumSubject::create([
            'user_id' => $this->studentId,
            'stage_id' => $this->stage_id,
            'curriculum_id' => $this->curriculum_id,
            'lang_id' => 0
        ]);

        $this->sendVerificationCode($student);
    }

    private function sendVerificationCode($student)
    {
        $verification_code = rand(100000, 999999);

        $verification = Verification::create([
            'user_id' => $this->studentId,
            'type' => 'student',
            'code' => $verification_code,
            'token' => Str::random(60),
            'email' => $student->email,
            'phone' => $student->phone,
            'expire' => time() + (60 * 60),
        ]);

        Cookie::queue('user_id', $this->studentId, 60);
        Cookie::queue('verification_id', $verification->id,60);



        Cookie::queue('user_id', $this->studentId, 60);
        Cookie::queue('verification_id', $verification->id,60);

      $user = User::find($this->studentId);
    if($this->inputstatus ==null){
       Mail::to($student->email)->send(new WelcomeUserMail($user));

        $this->reset();
        $this->dispatch('openModal_studentOtp');
        $this->dispatch('sendOtpStudent');



    }else{

          $newuser =  User::find($this->studentId);
          $newuser->update([
            'status'=>'active',
            'register_steps' => 8
          ]);

          auth()->guard('web')->login($newuser);
          return redirect()->route('home');

    }



        // try {
        //     $this->showVerification = true;
        //     $this->password = '';

        //     $this->time_remaining = 60;
        //     $this->dispatch('start_timer');

        //     session([
        //         'otp_time_remaining' => $this->time_remaining,
        //         'otp_resend_count' => $this->count
        //     ]);

        // } catch (\Exception $e) {
        //     $this->addError('email', 'فشل في إرسال رمز التحقق. يرجى المحاولة مرة أخرى.');
        //     return;
        // }
    }


    public function verifyOtp()
    {
        $this->validate([
            'otp' => 'required|digits:6'
        ], [
            'otp.required' => 'رمز التحقق مطلوب.',
            'otp.digits' => 'رمز التحقق يجب أن يكون 6 أرقام.',
        ]);

        $student = User::find($this->studentId);

        if (!$student) {
            $this->addError('otp', 'حدث خطأ. يرجى المحاولة مرة أخرى.');
            return;
        }

        $verification = Verification::where('user_id', $this->studentId)
            ->where('code', $this->otp)
            ->where('expire', '>', time())
            ->first();

        if (!$verification) {
            $this->addError('otp', 'رمز التحقق غير صحيح أو منتهي الصلاحية.');
            return;
        }

        $student->update([
            'email_verified_at' => now(),
        ]);

        $verification->delete();

        session()->forget(['otp_time_remaining', 'otp_resend_count']);

        auth()->guard('student')->login($student);

        return redirect()->route('student.dashboard');
    }

    public function ResendOtp()
    {
        try {
            if ($this->count <= 0) {
                $this->addError('otp', 'لقد تجاوزت الحد الأقصى للمحاولات. يرجى المحاولة مرة أخرى لاحقاً.');
                return;
            }
            $student = User::find($this->studentId);

            if (!$student) {
                $this->addError('otp', 'حدث خطأ. يرجى المحاولة مرة أخرى.');
                return;
            }

            Verification::where('user_id', $this->studentId)->delete();

            $verification_code = rand(100000, 999999);

            $verification = Verification::create([
                'user_id' => $this->studentId,
                'type' => 'student',
                'code' => $verification_code,
                'token' => Str::random(60),
                'email' => $student->email,
                'phone' => $student->phone,
                'expire' => time() + (60 * 60),
            ]);

            $this->resetErrorBag(['otp']);

            $this->otp = '';
            $this->verificationCodeDigits = ['', '', '', '', '', ''];
            $newOtp = sprintf('%06d', mt_rand(100000, 999999));
            session(['otp' => $newOtp, 'otp_email' => $this->email]);

            Mail::to($student->email)->send(new OtpVerificationMail($student, $verification));

            $this->count--;
            $this->time_remaining = 120;
            $this->dispatch('start_timer');

            session()->flash('message', 'تم إرسال رمز جديد إلى بريدك الإلكتروني');

        } catch (\Exception $e) {
            $this->addError('otp', 'حدث خطأ أثناء إرسال الرمز. يرجى المحاولة مرة أخرى.');
        }
    }

    public function clearOtpInputs()
    {
        $this->otp = '';
        $this->verificationCodeDigits = ['', '', '', '', '', ''];
        $this->resetErrorBag(['otp']);
    }

    public function resetTimer()
    {
        $this->time_remaining = 0;
        session(['otp_time_remaining' => 0]);
    }




}
