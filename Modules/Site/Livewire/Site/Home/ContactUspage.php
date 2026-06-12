<?php

namespace Modules\Site\Livewire\Site\Home;

use App\Models\ContactUs as ModelsContactUs;
use App\Models\Maillist;
use App\Models\Referrals;
use App\Models\User;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Livewire\Component;
use Illuminate\Support\Facades\Request;

class ContactUspage extends Component
{


    // قواعد التحقق من صحة البيانات
    // In your Livewire component
    public $sfname, $name, $email, $phone, $smessage,$type,$subject;

    // Define validation rules for each property
    protected $rules = [
        'name' => 'required|string|max:255',
        // 'lname' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        //'phone' => 'required|string|max:15',
        'smessage' => 'required|string|max:1000',
        'type' => 'required',
        'subject' => 'required',
    ];
    protected function messages()
    {
        return [
            'name.required' => __('ms_lang.name_required'),
            // 'lname.required' => __('ms_lang.lname_required'),
            'email.required' => __('ms_lang.email_required'),
            'email.email' => __('ms_lang.email_email'),
            'phone.required' => __('ms_lang.phone_required'),
            'smessage.required' => __('ms_lang.smessage_required'),
            'type.required' => __('ms_lang.type_required'),
            'subject.required' => __('ms_lang.subject_required'),
        ];
    }
    // Call the validate() method to trigger validation
    public function submitForm()
    {
        $this->validate();


        $contactUs = new ModelsContactUs;
        $contactUs->name = $this->name;
        $contactUs->email = $this->email;
        //$contactUs->mobile = $this->phone;
        $contactUs->subject = $this->subject;
        $contactUs->type = $this->type;
        $contactUs->message = $this->smessage;
         $contactUs->user_ip = Request::ip();
        // //$contactUs->user_pc_info = json_encode($this->getUserPCInfo()); // تخزين معلومات الجهاز

        // // حفظ البيانات
         $contactUs->save();


        session()->flash('message', 'تم إرسال استفسارك بنجاح! سنقوم بالتواصل معك قريبًا.');
        $this->reset(['sfname', 'name', 'email', 'smessage','type','subject']);
     }


    public function render()
    {
        return view('site::livewire.site.home.contact-us')
            ->layout('site::livewire.site.layouts.app');
    }

    //   public function newsletter(Request $request)
    //   {
    //     $data = $request->validate([
    //       'email' => 'required|email|unique:maillists,email',
    //     ], params: [
    //       'email.unique' => 'هذا البريد الإلكتروني مسجل بالفعل في القائمة البريدية.',
    //     ]);

    //     Maillist::create([
    //       'email' => $data['email'],
    //     ]);

    //     return redirect()->back()->with('success', 'تم الاشتراك في القائمة البريدية بنجاح.');
    //   }








}
