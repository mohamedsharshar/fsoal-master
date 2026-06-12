<?php

namespace Modules\Auth\Livewire\Site;

use App\Models\User;
use Illuminate\Support\Facades\Auth ;
use Livewire\Component;

class StudentLinkLogin extends Component
{

  public $parent,$parent_id;
  public $student,$student_id,$child_pin_code;
   protected $layout = null;


  public function mount($parent_id,$child_pin_code){
    
    $parent_id = base64_decode($parent_id);
    $parent = User::find($parent_id);
    if($parent){
      $this->parent = $parent;
      $this->parent_id = $parent_id;
    }
    if($child_pin_code){
      $this->child_pin_code = $child_pin_code;
      $student = User::where('pin_code',$child_pin_code)->first();
      if($student){
        $this->student = $student;
        $this->student_id = $student->id;
      }
    }
    
    if(!$this->student_id || !$this->parent_id){
         return redirect()->route('home');
    }

   $this->student_login_from_link();

  
  }



public function render()
{
    return view('auth::livewire.site.student-link-login')
    ->layout('auth::components.layouts.app');
}



   public function student_login_from_link(){
      $student = User::find($this->student_id);
      $parent = User::with('children')->find($this->parent_id);
      $children = $parent->children->pluck('id')->toArray();

if (
    $student &&
    $student->status === 'active' &&
    $student->can_login === 1 &&
    in_array($student->id, $children)
) {
    Auth::guard('student')->login($student);

    session()->flash('success', 'تم تسجيل الدخول بنجاح');

    return redirect('/');
} else {
    return redirect()->route('not_found');
}

    


      
  }










}
