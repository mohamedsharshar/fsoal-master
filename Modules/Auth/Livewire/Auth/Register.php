<?php

namespace Modules\Auth\Livewire\Auth;

use App\Models\BankAccount;
use App\Models\CountryCity;
use App\Models\Curriculum;
use App\Models\Referrals;
use App\Models\Stage;
use App\Models\Subject;
use App\Models\User;
use App\Models\UserCurriculumSubject;
use App\Models\UserDetail;
use App\Models\UserDocument;
use App\Models\Verification;
use Illuminate\Support\Str;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Request;
use Livewire\WithFileUploads;
use Modules\Auth\Emails\TeacherCompleteRegisterMail;
use Modules\Auth\Emails\VerifyUserMail;
use Modules\Auth\Emails\WelcomeUserMail;

class Register extends Component
{
    use WithFileUploads;
    public $name = '';
    public $password = '';
    public $country_code = '0020';
    public $password_confirmation = '';
    public $guard = null;
    public $steps = [], $steps_status = [];
    public $user, $count = 0, $time_remaining = 6, $verification, $otp, $otpBtn = "";
    public $fname, $lname, $phone, $email, $gender, $role_id, $nationality_id,
        $country_id, $identity_file, $identity_file_old, $countries = [], $user_id, $currentStep,
        $img, $img_old, $video_link, $bio;

    public $curriculums = [], $subjects = [], $stages = [], $user_stages, $inputs = [], $experiences = [],
        $user_langs, $user_curriculums, $user_subjects;
    public $account_owner, $card_bank_number, $bank_name;

    public $code;
    public $uploadProgress = 0;
    public $photo;
    public $bank_account_holder_name;
    public $bank_account_number, $account_bank_number;
    public $swift_code;
    public $currency;

    protected $listeners = ['upload:progress' => 'updateProgress'];

    public function updateProgress($progress)
    {
        $this->uploadProgress = $progress;
    }


    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email',
        'phone' => 'required|string|min:8|max:20|unique:users,phone',
        'password' => 'required|string|confirmed|min:8',
    ];


    protected function messages()
    {
        return [
            // Name
            'name.required' => __('auth.name.required'),
            'name.string' => __('auth.name.string'),
            'name.max' => __('auth.name.max'),

            // Email
            'email.required' => __('auth.email.required'),
            'email.email' => __('auth.email.email'),
            'email.unique' => __('auth.email.unique'),
            'email.max' => __('auth.email.max'),

            // Phone
            'phone.required' => __('auth.phone.required'),
            'phone.min' => __('auth.phone.min'),
            'phone.max' => __('auth.phone.max'),
            'phone.string' => __('auth.phone.string'),
            'phone.unique' => __('auth.phone.unique'),

            // Password
            'password.required' => __('auth.password.required'),
            'password.min' => __('auth.password.min'),
            'password.confirmed' => __('auth.password.confirmed'),
            'password.string' => __('auth.password.string'),
        ];
    }


    public function mount($guard = null, $token = null)
    {




        $referral_code = Cookie::get('referral_code');
        if ($referral_code) {
            $this->code = $referral_code;
        } else {
            $this->code = null;
        }




        if ($guard != 'teacher' && $guard != 'student') {
            return redirect()->route('not_found');
        }
        $this->guard = $guard;
        $this->getOtherData();
        $verification_id = Cookie::get('verification_id');
        if ($token) {
            $result = $this->getUserandVerification($token);

            if (!$result) {
                return redirect()->route('not_found');
            }

            if (
                $this->user?->register_steps < 8
                && $this->user?->role_id == 3
            ) {
                $this->nextStep($this->user?->register_steps);
            } else {
                $this->nextStep(8);
            }
        } elseif ($verification_id) {
            $this->verification = Verification::find($verification_id);
            $this->user = User::with('details')->find($this->verification?->user_id);
            $this->setUserData();

            if (
                $this->user?->register_steps >= 3 && $this->user?->register_steps < 8
                && $this->user?->role_id == 3
            ) {
                $this->nextStep($this->user?->register_steps);
            } elseif ($this->user?->register_steps < 3  && $this->user?->role_id == 3) {

                $this->nextStep();
            } else {
                $this->nextStep(8);
            }
        } else {

            $this->nextStep();
        }
    }

    public function render()
    {
        return view('auth::livewire.auth.register')->layout('auth::layouts.app');
    }

    // =========================step1======================================================//

    public function getOtherData()
    {

        $this->getStages();
        $this->getCountries();
        $this->getCurriculums();
        $this->getSubjects();
        $this->setinputs();
        $this->setexperience();

        $this->setUserData();
    }

    public function setinputs()
    {

        $this->inputs = [];
        if (!$this->user_id) {
            $user_id = Cookie::get('user_id');
            if ($user_id) {
                $this->user_id = $user_id;
                //dd($this->user_id);
            }
        }

        $data = UserCurriculumSubject::where(['deleted_at' => null, 'user_id' => $this->user_id])->get();
        if (count($data) > 0) {

            foreach ($data as $d) {
                $this->inputs[] = [
                    'id'            => $d->id ?? '',
                    'stage_id'      => $d->stage_id ?? '',
                    'curriculum_id' => $d->curriculum_id ?? '',
                    'subject_id'    => $d->subject_id ?? '',
                    'lang_id'       => $d->lang_id ?? '',
                ];
            }
        } else {
            $this->inputs[] = ['id' => '', 'stage_id' => '', 'curriculum_id' => '', 'subject_id' => '', 'lang_id' => ''];
        }
        //dd($data);

    }
    public function setexperience()
    {

        $this->experiences = [];
        if (!$this->user_id) {
            $user_id = Cookie::get('user_id');
            if ($user_id) {
                $this->user_id = $user_id;
                //dd($this->user_id);
            }
        }
        $data = UserDocument::where(['deleted_at' => null, 'user_id' => $this->user_id])->get();
        if (count($data) > 0) {

            foreach ($data as $d) {
                $this->experiences[] = [
                    'id'        => $d->id ?? '',
                    'type'      => $d->type ?? '',
                    'name'      => $d->name[app()->getLocale()] ?? '',
                    'start_date'    => $d->start_date . '-01-01' ?? '',
                    'end_date'       => $d->end_date . '-01-10' ?? '',
                    'description'       => $d->description[app()->getLocale()] ?? '',
                    'file'       => $d->file ?? '',
                ];
            }
            //dd($this->experiences);
        } else {
            $this->experiences[] = [
                'id' => '',
                'type' => '',
                'name' => '',
                'description' => '',
                'start_date' => '',
                'end_date' => '',
                'file' => ''
            ];
        }
        //dd($data);

    }
    public function getStages()
    {
        $stages = Stage::where(['deleted_at' => null, 'status' => 1])->get();
        if (count($stages) > 0) {
            $this->stages = $stages;
        }
        $this->user_stages = UserCurriculumSubject::where(['deleted_at' => null, 'user_id' => $this->user_id])
            ->pluck('stage_id')->toArray() ?? [];
    }
    public function getCurriculums()
    {
        $curriculums = Curriculum::where(['deleted_at' => null, 'status' => 1])->get();
        if (count($curriculums) > 0) {
            $this->curriculums = $curriculums;
        }
        $this->user_curriculums = UserCurriculumSubject::where(['deleted_at' => null, 'user_id' => $this->user_id])
            ->pluck('curriculum_id')->toArray() ?? [];

        //dd($curriculums[0]->name);
    }
    public function getSubjects()
    {
        $subjects = Subject::where(['deleted_at' => null, 'status' => 1])->get();
        if (count($subjects) > 0) {
            $this->subjects = $subjects;
        }
        $this->user_subjects = UserCurriculumSubject::where(['deleted_at' => null, 'user_id' => $this->user_id])
            ->pluck('subject_id')->toArray() ?? [];
    }
    public function getCountries()
    {
        $countries = CountryCity::where(['deleted_at' => null, 'parent_id' => 0, 'is_active' => 1])->get();
        if (count($countries) > 0) {
            $this->countries = $countries;
        } else {
            $this->countries = [];
        }
    }

    public function updateCountryId()
    {
        $this->nationality_id = $this->country_id;
    }
    public function updateNationalityId()
    {
        $this->country_id = $this->nationality_id;
    }




    public function saveEmail()
    {


        $this->validate([
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',  // add unique validation rule here
                'regex:/^[a-zA-Z0-9\"\'\,\.\*\+\-\=\_\#\$\%\&\^\@\(\)\?]+$/',
            ],
            'password' => 'required|string|min:6|max:50',
        ], [
            'email.required' => __('The email field is required.'),
            'email.email'    => __('The email must be a valid email address.'),
            'email.unique'   => __('This email is already taken.'),
            'email.regex'    => __('The email contains invalid characters.'),
            'email.max'      => __('The email must not exceed 255 characters.'),
            'password.required' => __('The password field is required.'),
            'password.min'    => __('The password must be at least 6 characters.'),
            'password.max'    => __('The password must not exceed 50 characters.'),
        ]);


        $check = $this->checkemail($this->email);
        if (!$check) {
            $this->addError('email', __('This email is already taken.'));
            return;
        }

        $userName = 'teacher_' . Str::random(5);
        $newuser = User::updateOrCreate([
            'email' => $this->email
        ], [
            'name' => $userName,
            'name_en' => $userName,
            'lname' => $userName,
            'username' => $userName,
            'password' => Hash::make($this->password),
            'role_id' => $this->guard === 'teacher' ? 3 : ($this->guard === 'student' ? 4 : 5),
            'register_steps' => 1
        ]);

        $userDetail = UserDetail::updateOrCreate([
            'user_id' => $newuser->id
        ], []);


        $this->user = $newuser;
        Mail::to($this->email)->send(new WelcomeUserMail($newuser));

        $this->nextStep(2);
    }
    ///////////////////////////////////////
    public function checkemail($email)
    {
        $user = User::where('email', $email)->first();
        if ($user) {
            if ($user->register_steps < 8 && $user->status == 'draft' && $user->role_id == 3) {
                return true;
            } else {
                return false;
            }
        } else {
            return true;
        }
    }
    //////////////////////////////////////
    public function nextStep($num = 1)
    {
        $this->currentStep = $num;
        for ($i = 1; $i <= 8; $i++) {
            if ($num > $i) {
                $this->steps_status[$i] = 'done';
                $this->steps[$i] = '';
            } elseif ($num == $i) {
                $this->steps_status[$i] = 'active';
                $this->steps[$i] = 'active';
            } else {
                $this->steps_status[$i] = '';
                $this->steps[$i] = '';
            }
        }

        $this->getOtherData();

        //dd($this->steps);
        // dd($num);
        if ($num == 2) {
            $this->sendOtp($this->user);
        }
    }
    ///////////////////////////////////////
    public function sendOtp($user)
    {
        $this->time_remaining = 60;
        $this->deleteOldRequests();
        $this->checkMyRequests($user);
    }

    public function checkMyRequests($user)
    {
        $recentRequests = Verification::where('email', $user->email)
            ->where('created_at', '>=', now()->subHour())
            ->get();

        $count = $recentRequests->count();

        if ($count > 2) {
            $this->count = 0;
            session()->flash('error', 'لقد تم تجاوز حد الطلبات في الساعة الماضية');
            return;
        } else {
            $this->count = 2 - $count;
            //dd($count);
        }

        $this->saveCodeAndSendEmailOrSms($user);
    }

    public function saveCodeAndSendEmailOrSms($user)
    {
        $verification = Verification::create([
            'type' => $this->guard ?? '',
            'user_id' => $user->id,
            'code' => rand(100000, 999999),
            'token' => Str::random(60),
            'email' => $user->email,
            'phone' => $user->phone,
            'expire' => time() + (60 * 60), // 1 hour expiration
        ]);

        $this->verification = $verification;

        Cookie::queue('user_id', $user->id, 60);
        Cookie::queue('verification_id', $verification->id, 60);


        Mail::to($user->email)->send(new VerifyUserMail($verification, $user));
        $this->dispatch('start_timer', time: $this->time_remaining, count: $this->count);
        //session()->flash('success', 'تم إرسال  رابط التحقق بنجاح، ينتهي صلاحية الرابط خلال ساعة واحدة');
    }
    public function deleteOldRequests()
    {
        Verification::where('created_at', '<=', now()->subHour())->delete();
    }

    public function resetTimer()
    {
        $this->time_remaining = 0;
    }
    public function ResendOtp()
    {

        if (!$this->user) {
            return redirect()->route('auth::notfound');
        }

        $this->sendOtp($this->user);
    }

    public function getUserandVerification($token)
    {
        $verification = Verification::where('token', $token)->first();
        //dd($verification);
        if (!$verification) {
            return false;
        }
        $this->verification = $verification;
        //$this->user = User::where('email', $verification->email)->first();
        $this->user = User::with('details')->find($this->verification?->user_id);

        $this->email = $verification->email;
        $this->user->name = $this->user->name ?? '';
        $this->user->lname = $this->user->lname ?? '';
        $this->user->phone = $this->user->phone ?? '';
        $this->user->gender = $this->user->gender ?? '';
        $this->user->role_id = $this->user->role_id ?? '';
        $this->user->nationality_id = $this->user->nationality_id ?? '';

        $this->setUserData();
        if ($this->user?->register_steps >= 3 && $this->user?->register_steps < 8) {

            $this->nextStep($this->user?->register_steps);
        } elseif ($this->user?->register_steps < 3) {

            $this->nextStep();
        } else {
            $this->nextStep(8);
        }
        //$this->nextStep(3);
        return true;
    }

    /*===========================step2========================================*/
    public function updateOtp()
    {
        if (strlen($this->otp) != 4) {
            $this->otpBtn = '';
        } else {
            $this->otpBtn = 'disabled';
        }
    }

    public function verifyOtp()
    {

        $validation = $this->validate([
            'otp' => 'required|numeric|digits:6',
        ], [
            'otp.required' => __('auth.otp.required'),
            'otp.numeric'  => __('auth.otp.numeric'),
            'otp.digits'   => __('auth.otp.digits'),
        ]);

        //dd($this->verification);
        $verification = Verification::where('token', $this->verification?->token)
            ->where('code', $this->otp)
            ->where('created_at', '>=', now()->subHour())
            ->first();

        if (!$verification) {
            $this->addError('otp', __('كود التفيل غير صحيح'));
            return;
        }
        $user = User::where(['id' => $verification->user_id, 'deleted_at' => null])->first();
        if (!$user) {
            return redirect()->route('not_found');
        }

        $user->email_verified_at = now();
        $user->status = 'draft';
        $user->register_steps = 2;
        $user->save();



        $this->nextStep(3);
    }

    /*===========================endstep2========================================*/
    /*===========================step3========================================*/

    protected function step3messages()
    {
        return [
            // Name
            'name.required'  => __('auth.name.required'),
            'name.string'    => __('auth.name.string'),
            'name.min'       => __('auth.name.min'),
            'name.max'       => __('auth.name.max'),

            // Last Name
            'lname.required' => __('auth.lname.required'),
            'lname.string'   => __('auth.lname.string'),
            'lname.min'      => __('auth.lname.min'),
            'lname.max'      => __('auth.lname.max'),

            // Phone
            'phone.required' => __('auth.phone.required'),
            'phone.regex'    => __('auth.phone.regex'),

            // Gender
            'gender.required' => __('auth.gender.required'),

            // Role
            'role_id.required' => __('auth.role_id.required'),

            // Country
            'country_id.required' => __('auth.country_id.required'),

            // Identity file
            'identity_file.required' => __('auth.identity_file.required'),
            'identity_file.image'    => __('auth.identity_file.image'),
            'identity_file.mimes'    => __('auth.identity_file.mimes'),
            'identity_file.max'      => __('auth.identity_file.max'),
        ];
    }

    public function savePersonalInfo()
    {
        $rules = [
            'name'       => 'required|string|min:3|max:20',
            'lname'      => 'required|string|min:3|max:20',
            'phone'      => 'required|regex:/^(\+?[0-9]{9,15})$/',
            'gender'     => 'required',
            'role_id'    => 'required',
            'country_id' => 'required',
        ];
        //dd($this->name,$this->lname,$this->phone,$this->gender,$this->role_id,$this->country_id);

        if ($this->identity_file_old) {
            $rules['identity_file'] = 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048';
        } else {
            $rules['identity_file'] = 'required|image|mimes:jpg,jpeg,png,gif|max:2048';
        }
        // dd($this->identity_file);
        $this->validate($rules, $this->step3messages());





        if ($this->identity_file) {
            $fileName = time() . '.' . $this->identity_file->getClientOriginalExtension();
            $this->identity_file->storeAs('', $fileName, 'public');
            $identityFileName = $fileName;
        } else {
            $identityFileName = $this->identity_file_old ?? '';
        }

        // $data=[
        //     'fname' => $this->fname,
        //     'lname' => $this->lname,
        //     'phone' => $this->phone,
        //     'gender' => $this->gender,
        //     'role_id' => $this->role_id,
        // ];
        //dd('jjjjjjjj');
        $newuser = User::find($this->user->id);
        $newuser->name = $this->name;
        $newuser->lname = $this->lname;
        $newuser->phone = $this->phone;
        $newuser->gender = $this->gender;
        $newuser->role_id = $this->role_id;
        $newuser->register_steps = 3;
        $newuser->save();


        $userDetail = UserDetail::updateOrCreate(
            ['user_id' => $this->user->id],
            [
                'country_id' => $this->country_id,
                'national_id_img' => $identityFileName,
            ]
        );

        // dd($userDetail);
        $this->nextStep(4);
    }


    public function prevStep($prv_step)
    {
        $step = $this->currentStep - 1;
        if ($step >= 3) {
            $this->nextStep($step);
        }
    }
    public function setUserData()
    {

        $this->name = $this->user->name ?? '';
        $this->lname = $this->user->lname ?? '';
        $this->phone = $this->user->phone ?? '';
        $this->gender = $this->user->gender ?? '';
        $this->role_id = $this->user->role_id ?? '';
        $this->email = $this->user->email ?? '';
        $this->user_id = $this->user->id ?? '';
        $this->img_old = $this->user->img ?? '';
        $this->video_link = $this->user->intro_video ?? '';
        $this->account_owner = $this->user->name ?? '';

        $details = UserDetail::where('user_id', $this->user?->id)->first();
        if ($details) {

            $this->country_id = $details->country_id ?? '';
            $this->identity_file_old = $details->national_id_img ?? '';

            $this->bio = $details?->bio ?? '';
            $this->bank_name = $details?->bank_name ?? '';
            //  $this->account_owner = $details?->account_owner ?? '';
            $this->card_bank_number = $details?->card_bank_number ?? '';
            $this->account_bank_number = $details?->card_bank_number ?? '';
            $this->swift_code = $details?->swift ?? '';
        }
    }



    /************************************step4***************************************************** */
    public function addInput()
    {
        $this->inputs[] = ['id' => '', 'stage_id' => '', 'curriculum_id' => '', 'subject_id' => '', 'lang_id' => ''];
    }

    public function removeInput($index, $id = 0)
    {

        unset($this->inputs[$index]);
        $this->inputs = array_values($this->inputs);

        if ($id != 0) {
            UserCurriculumSubject::where('id', $id)->delete();
        }
    }


    public function savestep4()
    {
        //dd($this->user_langs , $this->user_subjects,$this->user_curriculums,$this->user_stages);

        $rules = [
            'inputs.*.stage_id'      => 'required|exists:stages,id',
            'inputs.*.curriculum_id' => 'required|exists:curriculums,id',
            'inputs.*.subject_id'    => 'required|exists:subjects,id',
            'inputs.*.lang_id'       => 'required',
        ];

        $messages = [
            'inputs.*.stage_id.required'      => __('auth.inputs.stage_id.required'),
            'inputs.*.stage_id.exists'        => __('auth.inputs.stage_id.exists'),

            'inputs.*.curriculum_id.required' => __('auth.inputs.curriculum_id.required'),
            'inputs.*.curriculum_id.exists'   => __('auth.inputs.curriculum_id.exists'),

            'inputs.*.subject_id.required'    => __('auth.inputs.subject_id.required'),
            'inputs.*.subject_id.exists'      => __('auth.inputs.subject_id.exists'),

            'inputs.*.lang_id.required'       => __('auth.inputs.lang_id.required'),
        ];

        $this->validate($rules, $messages);

        //dd($this->inputs);



        foreach ($this->inputs as $input) {
            if (!empty($input['id'])) {
                UserCurriculumSubject::where('id', $input['id'])->update([
                    'user_id'       => $this->user->id,
                    'stage_id'      => $input['stage_id'],
                    'curriculum_id' => $input['curriculum_id'],
                    'subject_id'    => $input['subject_id'],
                    'lang_id'       => $input['lang_id'],
                ]);
            } else {
                UserCurriculumSubject::firstOrCreate([
                    'user_id'       => $this->user->id,
                    'stage_id'      => $input['stage_id'],
                    'curriculum_id' => $input['curriculum_id'],
                    'subject_id'    => $input['subject_id'],
                    'lang_id'       => $input['lang_id'],
                ]);
            }
        }

        $user = User::find($this->user->id);
        if ($user) {
            $user->register_steps = 4;
            $user->save();
        }
        $this->nextStep(5);
    }

    /******************************************step5************************************** */

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['video_link', 'bio', 'img'])) {
            $rules = [
                'video_link' => 'required|url',
                'bio'        => 'required|min:10|max:1000',
            ];
            if ($this->img_old) {
                $rules['img'] = 'nullable|image|mimes:jpg,jpeg,png|max:2048';
            } else {
                $rules['img'] = 'required|image|mimes:jpg,jpeg,png|max:2048';
            }

            $messages = [
                'img.required' => __('auth.img.required'),
                'img.mimes'    => __('auth.img.mimes'),
                'img.max'      => __('auth.img.max'),
                'img.image'    => __('auth.img.image'),


                'video_link.required' => __('auth.video_link.required'),
                'video_link.url'      => __('auth.video_link.url'),

                'bio.required'        => __('auth.bio.required'),
                'bio.min'             => __('auth.bio.min'),
                'bio.max'             => __('auth.bio.max'),
            ];

            $this->validateOnly($propertyName, $rules, $messages);
        } elseif (in_array($propertyName, ['name', 'lname', 'phone', 'gender', 'country_id', 'identity_file'])) {
            // قواعد step3
            $rules = [
                'name'       => 'required|string|min:3|max:20',
                'lname'      => 'required|string|min:3|max:20',
                'phone'      => 'required|regex:/^(\+?[0-9]{9,15})$/',
                'gender'     => 'required',
                //'role_id'    => 'required',
                'country_id' => 'required',
            ];

            if ($this->identity_file_old) {
                $rules['identity_file'] = 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048';
            } else {
                $rules['identity_file'] = 'required|image|mimes:jpg,jpeg,png,gif|max:2048';
            }

            $this->validateOnly($propertyName, $rules, $this->step3Messages());
        }
    }

    public function savestep5()
    {
        $rules = [
            'video_link' => 'required|url',
            'bio'        => 'required|min:10|max:1000',
        ];

        // Conditional image validation
        if ($this->img_old) {
            $rules['img'] = 'nullable|image|mimes:jpg,jpeg,png|max:2048';
        } else {
            $rules['img'] = 'required|image|mimes:jpg,jpeg,png|max:2048';
        }

        $messages = [
            'img.required' => __('auth.img.required'),
            'img.mimes'    => __('auth.img.mimes'),
            'img.max'      => __('auth.img.max'),
            'img.image'    => __('auth.img.image'),


            'video_link.required' => __('auth.video_link.required'),
            'video_link.url'      => __('auth.video_link.url'),

            'bio.required'        => __('auth.bio.required'),
            'bio.min'             => __('auth.bio.min'),
            'bio.max'             => __('auth.bio.max'),
        ];

        $this->validate($rules, $messages);



        if ($this->img) {
            $fileName = time() . '.' . $this->img->getClientOriginalExtension();
            $this->img->storeAs('', $fileName, 'public');
        }
        $user = User::find($this->user->id);
        if ($user) {
            $user->img = $fileName ?? $this->img_old;
            $user->intro_video = $this->video_link;
            $user->register_steps = 5;
            $user->bio = $this->bio;
            $user->save();

            $userDetail = UserDetail::updateOrCreate(
                ['user_id' => $this->user->id],
                [
                    'bio' => $this->bio,
                ]
            );
        }



        $user = User::find($this->user->id);
        if ($user) {
            $user->register_steps = 5;
            $user->save();
        }
        $this->nextStep(6);
    }
    /************************************* step6****************************************************/

    public function addExperience()
    {
        $this->experiences[] = [
            'id' => '',
            'type' => '',
            'name' => '',
            'description' => '',
            'start_date' => '',
            'end_date' => '',
            'file' => ''
        ];
    }

    public function removeExperience($index, $id = 0)
    {
        unset($this->experiences[$index]);
        $this->experiences = array_values($this->experience);

        if ($id != 0) {
            UserDocument::where('id', $id)->delete();
        }
    }


    public function savestep6()
    {

        $rules = [];
        // $messages = [
        //     'experiences.*.type.required' => 'الرجاء اختيار نوع الخبرة',
        //     'experiences.*.name.required' => 'الرجاء إدخال اسم الخبرة',
        //     'experiences.*.description.required' => 'الرجاء إدخال وصف الخبرة',
        //     'experiences.*.start_date.required' => 'الرجاء إدخال تاريخ بداية الخبرة',
        //     'experiences.*.end_date.required' => 'الرجاء إدخال تاريخ نهاية الخبرة',
        //     'experiences.*.file.required' => 'الرجاء إرفاق ملف الخبرة',
        //     'experiences.*.file.mimes' => 'نوع الملف يجب أن يكون pdf أو doc أو docx أو jpg أو jpeg أو png',
        //     'experiences.*.file.max' => 'حجم الملف يجب ألا يتجاوز 2MB',
        // ];
        // $messages = [
        //     'experiences.*.type.required'        => __('auth.experiences.*.type.required'),
        //     'experiences.*.name.required'        => __('auth.experiences.*.name.required'),
        //     'experiences.*.description.required' => __('auth.experiences.*.description.required'),
        //     'experiences.*.start_date.required'  => __('auth.experiences.*.start_date.required'),
        //     'experiences.*.end_date.required'    => __('auth.experiences.*.end_date.required'),
        //     'experiences.*.file.required'        => __('auth.experiences.*.file.required'),
        //     'experiences.*.file.mimes'           => __('auth.experiences.*.file.mimes'),
        //     'experiences.*.file.max'             => __('auth.experiences.*.file.max'),
        // ];
        $messages = [
            'experiences.*.type.required'         => __('auth.experiences.*.type.required'),
            'experiences.*.name.required'         => __('auth.experiences.*.name.required'),
            'experiences.*.description.required'  => __('auth.experiences.*.description.required'),
            'experiences.*.start_date.required'   => __('auth.experiences.*.start_date.required'),
            'experiences.*.start_date.before_or_equal' => __('auth.experiences.*.start_date.before_or_equal'),
            'experiences.*.end_date.required'     => __('auth.experiences.*.end_date.required'),
            'experiences.*.end_date.after'        => __('auth.experiences.*.end_date.after'),
            'experiences.*.end_date.before_or_equal' => __('auth.experiences.*.end_date.before_or_equal'),
            'experiences.*.file.required'         => __('auth.experiences.*.file.required'),
            'experiences.*.file.mimes'            => __('auth.experiences.*.file.mimes'),
            'experiences.*.file.max'              => __('auth.experiences.*.file.max'),
        ];


        foreach ($this->experiences as $index => $experience) {
            $rules["experiences.$index.type"] = 'required';
            $rules["experiences.$index.name"] = 'required';
            $rules["experiences.$index.description"] = 'required';
            // $rules["experiences.$index.start_date"] = 'required';
            // $rules["experiences.$index.end_date"] = 'required';
            $rules["experiences.$index.start_date"]  = 'required|date|before_or_equal:today';
            $rules["experiences.$index.end_date"]    = "required|date|after:experiences.$index.start_date|before_or_equal:today";


            if (empty($experience['id'])) {
                $rules["experiences.$index.file"] = 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048';
            } else {
                // لو عنده id => الملف ممكن يكون محفوظ باسم (string) أو جديد (object)
                if (isset($experience['file']) && !is_string($experience['file'])) {
                    // لو رفع ملف جديد (object)
                    $rules["experiences.$index.file"] = 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048';
                } else {
                    // لو لسه اسم الملف جاي من الداتا بيز → مفيش validation مطلوب
                    $rules["experiences.$index.file"] = 'nullable';
                }
            }
        }

        // Validate with dynamic rules
        $validated = $this->validate($rules, $messages);

        //dd($validated); // check the validated data

        $lang = app()->getLocale() ?? 'ar';

        foreach ($this->experiences as $experience) {
            if (!empty($experience['id'])) {
                $dataToUpdate = [
                    'user_id' => $this->user->id,
                    'type' => $experience['type'],
                    'name' => [$lang => $experience['name']],
                    'institution' => $experience['type'],
                    'description' => [$lang => $experience['description']],
                    'start_date' => $experience['start_date'],
                    'end_date' => $experience['end_date'],
                ];
                if (!empty($experience['file']) && is_object($experience['file'])) {
                    $fileName = time() . '_' . $experience['file']->getClientOriginalName();
                    $experience['file']->storeAs('', $fileName, 'public');
                    $dataToUpdate['file'] = $fileName;
                }
                UserDocument::where('id', $experience['id'])->update($dataToUpdate);
            } else {
                $dataToInsert = [
                    'user_id' => $this->user->id,
                    'type' => $experience['type'],
                    'name' => [$lang => $experience['name']],
                    'institution' => $experience['type'],
                    'description' => [$lang => $experience['description']],
                    'start_date' => $experience['start_date'],
                    'end_date' => $experience['end_date'],
                ];
                if (!empty($experience['file']) && is_object($experience['file'])) {
                    $fileName = time() . '_' . $experience['file']->getClientOriginalExtension(); //getClientOriginalName();
                    $experience['file']->storeAs('', $fileName, 'public');
                    $dataToInsert['file'] = $fileName;
                }
                UserDocument::create($dataToInsert);
            }
        }


        $user = User::find($this->user->id);
        if ($user) {
            $user->register_steps = 6;
            $user->save();
        }
        $this->nextStep(7);
    }

    /************************************* step7****************************************************/

    public function savestep7()
    {


        //dd($this->account_bank_number);
        $this->validate([
            'account_owner'           => 'nullable|string|max:100',
            'account_bank_number'  => 'nullable|string|max:34',
            'bank_name'            => 'nullable|string|max:100',
            'swift_code'           => 'nullable|string|max:11',
            'currency'             => 'nullable|in:SAR,EGP',
        ], [
            'account_owner.required'          => __('auth.bank_account_holder_name_required'),
            'account_bank_number.required' => __('auth.bank_account_number_required'),
            'bank_name.required'           => __('auth.bank_name_required'),
            'currency.required'            => __('auth.currency_required'),
        ]);




        $user = User::find($this->user->id);
        if ($user) {
            $user->register_steps = 7;
            //$user->name = $this->account_owner;
            $user->save();
        }

        $detail = UserDetail::updateOrCreate(
            ['user_id' => $this->user->id],
            [
                'bank_owner'          => $this->account_owner,
                'card_bank_number' => $this->account_bank_number,
                'bank_name'           => $this->bank_name,
                'swift'          => $this->swift_code,
                //    'currency'            => $this->currency,
            ]
        );

        //    $detail = BankAccount::updateOrCreate(
        //     ['user_id'=>$this->user->id],
        //     [
        //         'account_owner'          => $this->account_owner,
        //         'account_number' => $this->account_bank_number,
        //         'iban'           => $this->account_bank_number,
        //         'name'           => $this->bank_name,
        //         'swift'          => $this->swift_code,
        //         'currency'            => $this->currency,
        //         ]
        //     );
        $detail = BankAccount::updateOrCreate(
            [
                'user_id'       => $this->user->id,
                'account_number' => $this->account_bank_number,
            ],
            [
                'account_owner'  => $this->account_owner,
                'iban'           => $this->account_bank_number,
                'name'           => $this->bank_name,
                'swift'          => $this->swift_code,
                'currency'       => $this->currency,
            ]
        );

        $this->nextStep(8);
    }
    /************************************* step8****************************************************/

    public function savestep8()
    {


        //dd('finish');
        $user = User::find($this->user->id);


        if ($user) {
            $user->register_steps = 8;
            $user->status = 'pending';
            $user->save();



            /**************************if referral link***************************** */
            if ($this->code) {
                $linkowner = User::where(['referral_code' => $this->code, 'status' => 'active', 'deleted_at' => null])->first();
                if ($linkowner) {
                    Referrals::create([
                        'referrer_id'      => $linkowner->id,
                        'referred_user_id' => $user->id, // or $this->user_id
                        'referral_code'    => $this->code,
                        'source'           => 'web',
                        'status'           => 'pending',
                        'ip_address'       => Request::ip(),
                        'user_agent'       => Request::header('User-Agent'),
                    ]);
                }

                Cookie::queue(Cookie::forget('referral_code'));
            }
            /***************************************************** */
        }





        Mail::to($user->email)->send(new TeacherCompleteRegisterMail($user));
        return redirect('/');
    }
}
