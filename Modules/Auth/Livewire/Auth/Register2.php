<?php

namespace Modules\Auth\Livewire\Auth;

use App\Models\CountryCity;
use App\Models\Curriculum;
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
use Livewire\WithFileUploads;
use Modules\Auth\Emails\VerifyUserMail;
use Modules\Auth\Emails\WelcomeUserMail;

class Register2 extends Component
{
   use WithFileUploads;
    public $name = '';
    public $password = '';
    public $country_code = '0020';
    public $password_confirmation = '';
    public $guard = null;
    public $steps=[],$steps_status = [];
    public $user, $count = 0,$time_remaining =6,$verification,$otp,$otpBtn="";
    public $fname, $lname, $phone, $email, $gender, $role_id, $nationality_id,
     $country_id, $identity_file,$identity_file_old,$countries=[],$user_id,$currentStep,
     $img,$img_old,$video_link,$bio;

     public $curriculums=[],$subjects=[],$stages=[],$user_stages,$inputs=[],$experiences=[],
     $user_langs,$user_curriculums,$user_subjects;
      public $bank_owner,$card_bank_number,$bank_name;
public $uploadProgress = 0;

protected $listeners = ['upload:progress' => 'updateProgress'];

public function updateProgress($progress)
{
    $this->uploadProgress = $progress;
}
    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email',
        'phone' => 'required|string|min:8|max:20',
        'password' => 'required|string|confirmed|min:8',
    ];

    protected function messages()
    {
        return [
            // English messages
            'name.required' => __('The name field is required.'),
            'name.string' => __('The name must be a string.'),
            'name.max' => __('The name must not exceed 255 characters.'),

            'email.required' => __('The email field is required.'),
            'email.email' => __('The email must be a valid email address.'),
            'email.unique' => __('This email is already taken.'),
            'email.max' => __('The email must not exceed 255 characters.'),

            'phone.required' => __('The phone field is required.'),
            'phone.min' => __('The phone number must be at least 8 digits.'),
            'phone.max' => __('The phone number must not exceed 20 digits.'),
            'phone.string' => __('The phone must be a string.'),

            'password.required' => __('The password field is required.'),
            'password.min' => __('The password must be at least 8 characters.'),
            'password.confirmed' => __('Password confirmation does not match.'),
            'password.string' => __('The password must be a string.'),
        ];


    }

    public function mount($guard=null,$token=null){


           if($guard != 'teacher' && $guard != 'student'){
                return redirect()->route('not_found');
           }
           $this->guard = $guard;
           $this->getOtherData();
          $verification_id = Cookie::get('verification_id');

          if($token){
              $result= $this->getUserandVerification($token);

              if(!$result){
                return redirect()->route('not_found');
              }
          }elseif($verification_id){
            $this->verification = Verification::find($verification_id);
            $this->user = User::with('details')->find($this->verification?->user_id);
            $this->setUserData();

            if($this->user->register_steps >=3 && $this->user->register_steps < 8){
                $this->nextStep($this->user->register_steps);
            }elseif($this->user->register_steps < 3){
                $this->nextStep();
            }else{
                $this->nextStep(8);
            }
          }else{
            $this->nextStep();
          }
    }

    public function render()
    {
        return view('auth::livewire.auth.register')->layout('auth::layouts.app');
    }

// =========================step1======================================================//

public function getOtherData(){

    $this->getStages();
    $this->getCountries();
    $this->getCurriculums();
    $this->getSubjects();
    $this->setinputs();
    $this->setexperience();
}

public function setinputs(){

  $this->inputs = [];
  if(!$this->user_id){
    $user_id = Cookie::get('user_id');
    if($user_id){
        $this->user_id = $user_id;
        //dd($this->user_id);
    }
  }
    $data = UserCurriculumSubject::where(['deleted_at'=>null,'user_id'=>$this->user_id])->get();
    if(count($data)>0){

        foreach($data as $d){
            $this->inputs[] = [
                'id'            => $d->id ?? '',
                'stage_id'      => $d->stage_id ?? '',
                'curriculum_id' => $d->curriculum_id ?? '',
                'subject_id'    => $d->subject_id ?? '',
                'lang_id'       => $d->lang_id ?? '',
            ];
        }
    }else{
        $this->inputs[] = ['id' => '', 'stage_id' => '', 'curriculum_id' => '', 'subject_id' => '', 'lang_id' => ''];
    }
    //dd($data);

}
public function setexperience(){

  $this->experiences = [];
  if(!$this->user_id){
    $user_id = Cookie::get('user_id');
    if($user_id){
        $this->user_id = $user_id;
        //dd($this->user_id);
    }
  }
    $data = UserDocument::where(['deleted_at'=>null,'user_id'=>$this->user_id])->get();
    if(count($data)>0){

        foreach($data as $d){
            $this->experiences[] = [
                'id'        => $d->id ?? '',
                'type'      => $d->type ?? '',
                'name'      => $d->name ?? '',
                'start_date'    => $d->start_date ?? '',
                'end_date'       => $d->end_date ?? '',
                'description'       => $d->description ?? '',
                'file'       => $d->file ?? '',
            ];
        }
    }else{
        $this->experiences[] = ['id'=>'','type' => '', 'name' => '', 'description' => '',
        'start_date' => '', 'end_date' => '','file' => ''];
    }
    //dd($data);

}
public function getStages(){
   $stages = Stage::where('deleted_at',null)->get();
   if(count($stages)>0){
     $this->stages = $stages;
   }
     $this->user_stages = UserCurriculumSubject::where(['deleted_at'=>null,'user_id'=>$this->user_id])
    ->pluck('stage_id')->toArray() ?? [];
}
public function getCurriculums(){
   $curriculums = Curriculum::where('deleted_at',null)->get();
   if(count($curriculums)>0){
     $this->curriculums = $curriculums;
   }
  $this->user_curriculums = UserCurriculumSubject::where(['deleted_at'=>null,'user_id'=>$this->user_id])
    ->pluck('curriculum_id')->toArray() ?? [];

    //dd($curriculums[0]->name);
}
public function getSubjects(){
   $subjects = Subject::where('deleted_at',null)->get();
   if(count($subjects)>0){
      $this->subjects = $subjects;
   }
    $this->user_subjects = UserCurriculumSubject::where(['deleted_at'=>null,'user_id'=>$this->user_id])
    ->pluck('subject_id')->toArray() ?? [];
}
public function getCountries(){
    $countries = CountryCity::where(['deleted_at'=>null,'parent_id'=> 0])->get();
    if(count($countries) > 0){
        $this->countries = $countries;
    }else{
       $this->countries = [];
    }
}

public function updateCountryId(){
    $this->nationality_id = $this->country_id;
}
public function updateNationalityId(){
    $this->country_id = $this->nationality_id;
}




public function saveEmail(){
    $this->validate([
        'email' => [
            'required',
            'string',
            'email',
            'max:255',
            'regex:/^[a-zA-Z0-9\"\'\,\.\*\+\-\=\_\#\$\%\&\^\@\(\)\?]+$/',
        ],
       'password' => 'required|min:6|max:50',
    ], [
        'email.required' => __('The email field is required.'),
        'email.email'    => __('The email must be a valid email address.'),
        'email.unique'   => __('This email is already taken.'),
        'email.regex'    => __('The email contains invalid characters.'),
        'email.max'      => __('The email must not exceed 255 characters.'),
        'password.required' => __('The password field is required.'),
        'password.regex'    => __('The password contains invalid characters.'),
    ]);

  $check =$this->checkemail($this->email);
  if (!$check) {
    $this->addError('email', __('This email is already taken.'));
    return;
  }

$newuser= User::updateOrCreate([
    'email' => $this->email
],[
    'name'=> '',
    'username'=> 'user-'.Str::random(5),
    'password'=>Hash::make($this->password),
    'role_id' => $this->guard === 'teacher' ? 3: ($this->guard === 'student' ? 4 : 5),
    'register_steps' => 1
]);

  $userDetail = UserDetail::updateOrCreate([
    'user_id' => $newuser->id
],[

]);


    $this->user = $newuser;
      //Mail::to($this->email)->send(new WelcomeUserMail($newuser));

    // Mail::to($this->email)->send(new VerifyUserMail($newuser));
    $this->nextStep(2);

}
///////////////////////////////////////
public function checkemail($email){
    $user = User::where('email', $email)->first();
    if ($user) {
         if($user->register_steps < 8){
            return true;
         }else{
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


    //dd($this->steps[6]);
    // dd($num);
    if ($num ==2) {
         $this->sendOtp($this->user);
    }
}
///////////////////////////////////////
public function sendOtp($user)
{
    $this->time_remaining = 6;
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
        'code' => rand(1000, 9999),
        'token' => Str::random(60),
        'email' => $user->email,
        'phone' => $user->phone,
        'expire' => time() + (60 * 60), // 1 hour expiration
    ]);

    $this->verification = $verification;

Cookie::queue('user_id', $user->id, 60);
Cookie::queue('verification_id', $verification->id,60);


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

public function getUserandVerification($token){
    $verification = Verification::where('token', $token)->first();
    if(!$verification){
        return false;
    }
    $this->verification = $verification;
    //$this->user = User::where('email', $verification->email)->first();
    $this->user = User::with('details')->find($this->verification?->user_id);

    $this->email = $verification->email;
    $this->user->fname = $this->user->fname ?? '';
    $this->user->lname = $this->user->lname ?? '';
    $this->user->phone = $this->user->phone ?? '';
    $this->user->gender = $this->user->gender ?? '';
    $this->user->role_id = $this->user->role_id ?? '';
    $this->user->nationality_id = $this->user->nationality_id ?? '';

          $this->setUserData();

            if($this->user->register_steps >=3 && $this->user->register_steps < 8){
                $this->nextStep($this->user->register_steps);
            }elseif($this->user->register_steps < 3){
                $this->nextStep();
            }else{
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

public function verifyOtp(){

       $validation = $this->validate([
            'otp' => 'required|numeric|digits:4',
       ],[
             'otp.required' => 'الرجاء إدخال رمز التحقق',
             'otp.numeric' => 'الرجاء إدخال رمز التحقق بشكل صحيح',
             'otp.digits' => 'الرجاء إدخال رمز التحقق بشكل صحيح',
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
          $user = User::where(['id'=>$verification->user_id, 'deleted_at'=>null])->first();
          if (!$user) {
                return redirect()->route('not_found');
          }

          $user->email_verified_at = now();
          $user->status = 'draft';
          $user->register_steps = 2;
          $user->save();



          $this->nextStep(3);


}

/*===========================step2========================================*/
/*===========================step3========================================*/

public function savePersonalInfo(){
 $rules = [
    'name' => 'required|string|min:3',
    'lname' => 'required|string|min:3',
    'phone' => 'required|regex:/^(\+?[0-9]{9,15})$/',
    'gender' => 'required',
    'role_id' => 'required',
  //  'nationality_id' => 'required',
    'country_id' => 'required',
    //'identity_file' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
];

if($this->identity_file_old){
    $rules['identity_file'] = 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048';
}else{
    $rules['identity_file'] = 'required|image|mimes:jpg,jpeg,png,gif|max:2048';
}

$this->validate($rules);
//dd('kkkk');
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
  ['user_id'=>$this->user->id],
  [
    'country_id' => $this->country_id,
    'national_id_img' => $identityFileName,
  ]
  );

// dd($userDetail);
$this->nextStep(4);




}


public function prevStep($prv_step){
    $step = $this->currentStep - 1;
    if($step >= 3){
       $this->nextStep($step);
    }
}
public function setUserData(){

    $this->name = $this->user->name ?? '';
    $this->lname = $this->user->lname ?? '';
    $this->phone = $this->user->phone ?? '';
    $this->gender = $this->user->gender ?? '';
    $this->role_id = $this->user->role_id ?? '';
    $this->email = $this->user->email;
    $this->user_id = $this->user->id;
    $this->img_old = $this->user->img;
    $this->video_link = $this->user->intro_video;

    $details = UserDetail::where('user_id', $this->user->id)->first();
    $this->country_id = $details->country_id ?? '';
    $this->identity_file_old = $details->national_id_img ?? '';

    $this->bio = $details?->bio ?? '';
    $this->bank_name = $details?->bank_name ?? '';
    $this->bank_owner = $details?->bank_owner ?? '';
    $this->card_bank_number = $details?->card_bank_number ?? '';


}



/************************************step4***************************************************** */
  public function addInput()
  {
      $this->inputs[] = ['id'=>'','stage_id' => '', 'curriculum_id' => '', 'subject_id' => '', 'lang_id' => ''];
  }

  public function removeInput($index,$id=0)
  {

      unset($this->inputs[$index]);
      $this->inputs = array_values($this->inputs);

      if($id != 0){
          UserCurriculumSubject::where('id',$id)->delete();
      }
  }


public function savestep4(){
  //dd($this->user_langs , $this->user_subjects,$this->user_curriculums,$this->user_stages);

    $rules = [
        'inputs.*.stage_id' => 'required|exists:stages,id',
        'inputs.*.curriculum_id' => 'required|exists:curriculums,id',
        'inputs.*.subject_id' => 'required|exists:subjects,id',
        'inputs.*.lang_id' => 'required',
    ];

$messages = [
        'inputs.*.stage_id.required' => 'الرجاء اختيار الصف الدراسى',
        'inputs.*.curriculum_id.required' => 'الرجاء اختيار المنهج الدراسى',
        'inputs.*.subject_id.required' => 'الرجاء اختيار المادة الدراسية',
        'inputs.*.lang_id.required' => 'الرجاء اختيار اللغة',
    ];
    $this->validate($rules,$messages);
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
        if($user){
        $user->register_steps = 4;
        $user->save();
        }
        $this->nextStep(5);

}

/******************************************step5************************************** */

public function savestep5(){
     $rules = [
        'video_link' => 'required|url',
        'bio'=>'required',
    ];

  $messages = [
        'img.required' => 'الرجاء رفع صورة شخصية',
        'img.mimes' => 'صيغة المرفق يجب ان تكون jpg,jpeg,png',
        'img.max' => 'حجم المرفق يجب ان لا يزيد عن 2 ميجا',
        'video_link.required' => 'الرجاء رفع رابط الفيديو',
        'video_link.url' => 'الرجاء رفع رابط صالح',
        'bio.required' => 'الرجاء كتابة نبذة عن نفسك',
    ];

  if($this->img_old){
    $rules['img'] = 'nullable|mimes:jpg,jpeg,png|max:2048';
  }else{
    $rules['img'] = 'required|mimes:jpg,jpeg,png|max:2048';
  }

    $this->validate($rules,$messages);


if ($this->img) {
    $fileName = time() . '.' . $this->img->getClientOriginalExtension();
    $this->img->storeAs('', $fileName, 'public');
}
    $user = User::find($this->user->id);
    if($user){
        $user->img = $fileName ?? $this->img_old;
        $user->intro_video = $this->video_link;
        $user->register_steps = 5;
        $user->save();

        $userDetail = UserDetail::updateOrCreate(
            ['user_id'=>$this->user->id],
            [
                'bio' => $this->bio,
                ]
            );
    }



    $user = User::find($this->user->id);
        if($user){
        $user->register_steps = 5;
        $user->save();
        }
    $this->nextStep(6);



}
/************************************* step6****************************************************/

 public function addExperience()
    {
        $this->experiences[] = ['id'=>'','type' => '', 'name' => '', 'description' => '',
        'start_date' => '', 'end_date' => '','file' => ''];
    }

public function removeExperience($index,$id=0)
{
    unset($this->experiences[$index]);
    $this->experiences = array_values($this->experience);

    if($id != 0){
        UserDocument::where('id',$id)->delete();
    }
}


public function savestep6(){

$rules = [];
$messages = [
    'experiences.*.type.required' => 'الرجاء اختيار نوع الخبرة',
    'experiences.*.name.required' => 'الرجاء إدخال اسم الخبرة',
    'experiences.*.description.required' => 'الرجاء إدخال وصف الخبرة',
    'experiences.*.start_date.required' => 'الرجاء إدخال تاريخ بداية الخبرة',
    'experiences.*.end_date.required' => 'الرجاء إدخال تاريخ نهاية الخبرة',
    'experiences.*.file.required' => 'الرجاء إرفاق ملف الخبرة',
    'experiences.*.file.mimes' => 'نوع الملف يجب أن يكون pdf أو doc أو docx أو jpg أو jpeg أو png',
    'experiences.*.file.max' => 'حجم الملف يجب ألا يتجاوز 2MB',
];

foreach ($this->experiences as $index => $experience) {
    $rules["experiences.$index.type"] = 'required';
    $rules["experiences.$index.name"] = 'required';
    $rules["experiences.$index.description"] = 'required';
    $rules["experiences.$index.start_date"] = 'required';
    $rules["experiences.$index.end_date"] = 'required';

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
            $fileName = time() . '_' . $experience['file']->getClientOriginalName();
            $experience['file']->storeAs('', $fileName, 'public');
            $dataToInsert['file'] = $fileName;
        }
        UserDocument::create($dataToInsert);
    }
}


$user = User::find($this->user->id);
if($user){
    $user->register_steps = 6;
    $user->save();
}
$this->nextStep(7);
}

/************************************* step7****************************************************/

public function savestep7(){

  $rules = [
        'bank_owner' => 'required|string|min:3',
        'card_bank_number' => 'required|string|min:16|max:16',
        'bank_name' => 'required|string|min:3',
    ];

  $messages = [
        'bank_owner.required' => 'الرجاء إدخال اسم صاحب الحساب',
        'bank_owner.string' => 'الرجاء إدخال اسم صاحب الحساب بشكل صحيح',
        'bank_owner.min' => 'اسم صاحب الحساب يجب أن لا يقل عن 3 حروف',

        'card_bank_number.required' => 'الرجاء إدخال رقم الحساب البنكي',
        'card_bank_number.string' => 'الرجاء إدخال رقم الحساب البنكي بشكل صحيح',
        'card_bank_number.min' => 'رقم الحساب البنكي يجب أن لا يقل عن 16 رقم',
        'card_bank_number.max' => 'رقم الحساب البنكي يجب أن لا يزيد عن 16 رقم',

        'bank_name.required' => 'الرجاء إدخال اسم البنك',
        'bank_name.string' => 'الرجاء إدخال اسم البنك بشكل صحيح',
        'bank_name.min' => 'اسم البنك يجب أن لا يقل عن 3 حروف',
    ];

    $this->validate($rules,$messages);


    $user = User::find($this->user->id);
    if($user){
        $user->register_steps = 7;
        $user->save();
    }

        $detail = UserDetail::updateOrCreate(
            ['user_id'=>$this->user->id],
            [
                'bank_owner' => $this->bank_owner,
                'card_bank_number' => $this->card_bank_number,
                'bank_name' => $this->bank_name,
                ]
            );


     $this->nextStep(8);

  }
/************************************* step8****************************************************/

public function savestep8(){


  //dd('finish');
    $user = User::find($this->user->id);
    if($user){
        $user->register_steps = 8;
        $user->status = 'pending';
        $user->save();
    }

    return redirect('/');
  }



}
