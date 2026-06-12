<?php

namespace Modules\Site\Livewire\Site\Home;

use App\Models\CountryCity;
use App\Models\Enrollment;
use App\Models\Faq;
use App\Models\Maillist;
use App\Models\Referrals;
use App\Models\StaticPage;
use App\Models\Statistic;
use App\Models\User;
use App\Models\UserDocument;
use App\Models\UserRate;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Livewire\Component;
use Illuminate\Support\Facades\Request;
use Modules\Site\Livewire\Site\Payments\TeacherGroup;

class AboutUS extends Component
{

    public $about_us,$vision,$mission,$ourValues,$ourServices,
    $features,$targetGroup,$goals,$faqs,$userrates,$statistics;


    public function mount(){
        $about_us = StaticPage::where(['id'=>1,'is_active'=>'Y','deleted_at'=>null])->first();
        $vision = StaticPage::where(['id'=>2,'is_active'=>'Y','deleted_at'=>null])->first();
        $mission = StaticPage::where(['id'=>3,'is_active'=>'Y','deleted_at'=>null])->first();
        $ourValues = StaticPage::where(['id'=>4,'is_active'=>'Y','deleted_at'=>null])->first();
        $ourServices = StaticPage::where(['id'=>5,'is_active'=>'Y','deleted_at'=>null])->first();
        $features = StaticPage::where(['id'=>6,'is_active'=>'Y','deleted_at'=>null])->first();
        $targetGroup=StaticPage::where(['id'=>7,'is_active'=>'Y','deleted_at'=>null])->first();
        $goals = StaticPage::where(['id'=>8,'is_active'=>'Y','deleted_at'=>null])->first();

        $faqs = Faq::where('status',1)->where('type','faqs')
                  ->orderBy('ord','desc')->get();
        $userrates = UserRate::with('user','teacher')
                  ->orderBy('id','desc')->get();

        $statistics = Statistic::where('status',1)->get();

        $this->about_us = $about_us;
        $this->vision = $vision;
        $this->mission = $mission;
        $this->ourValues = $ourValues;
        $this->ourServices = $ourServices;
        $this->features = $features;
        $this->targetGroup = $targetGroup;
        $this->goals = $goals;
        $this->faqs = $faqs;
        $this->userrates = $userrates;
        $this->statistics = $statistics;



    }
  public function render()
  {

    // $stats['studentsCount'] = User::where('role_id', User::STUDENT)->count();
    // $stats['enrollmentsCount'] = Enrollment::select('student_id')->distinct('student_id')->count();
    // $stats['coursesCount'] = TeacherGroup::whereIn('type', ['class', 'package'])->count();
    // $stats['teachersCount'] = User::where('role_id', User::TEACHER)->count();
    // $stats['docsCount'] = UserDocument::count();
    // $stats['countriesCount'] = CountryCity::whereNull('parent_id')->count();

    // dd($stats);

    return view('site::livewire.site.home.about-us', [
      'page' => StaticPage::find(4),
    ])
      ->layout('site::livewire.site.layouts.app');
  }

  public function newsletter(Request $request)
  {
    $data = $request->validate([
      'email' => 'required|email|unique:maillists,email',
    ], params: [
      'email.unique' => 'هذا البريد الإلكتروني مسجل بالفعل في القائمة البريدية.',
    ]);

    Maillist::create([
      'email' => $data['email'],
    ]);

    return redirect()->back()->with('success', 'تم الاشتراك في القائمة البريدية بنجاح.');
  }

}
