<?php

namespace Modules\Site\Livewire\Site\Teacher;

use App\Models\Enrollment;
use App\Models\Subject;
use App\Models\TeacherGroup;
use App\Models\TeacherSubjectPrice;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserCurriculumSubject;
use App\Models\UserDocument;
use App\Models\UserFavorite;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;
use App\Services\TelrPaymentService;


class TeacherDetail extends Component
{


  public $teacher_id, $teacher, $experiences = [], $prices = [], $subject_price;
  public $selectedTime, $class_id, $class, $bookprice, $booksubject, $booksubjectId,
   $teacherSubjects,$selectedDate,$selectedTimeId;

  public $booksubject_id ;

  public $children=[],$child_id, $parent_id, $classperiod=60,$newprice = 0,$xcheck=false,$pricedev=false,$class_notes='';

  protected $listeners = ['new_order' => 'new_order'];

public function updatedXcheck($value){
   if($value){
     $this->newprice = $this->bookprice/2 ?? '0';
     $this->classperiod = 30;
   }else{
     $this->newprice = $this->bookprice ?? '0';
     $this->classperiod = 60;

   }
}


  public function mount($id)
  {
    if ($id) {
      $this->teacher_id = base64_decode($id);
      $this->teacher = User::find($this->teacher_id);
      $this->getExperiences();
      $this->prices = $this->getTeacherSubject();
      $this->teacherSubjects = $this->getTeacherSubjectsprice($this->teacher_id);

      if (!$this->teacher) {
        return redirect()->route('home');
      }
    } else {
      return redirect()->route('home');
    }
  }

  public function render()
  {
    return view('site::livewire.site.teacher.teacher-detail')
      ->layout('site::livewire.site.layouts.app');
  }



  #[On('clearClassNotes')]
  public function clearClassNotes(){
      $this->class_notes = '';
  }

 public function getTeacherPricemax_min($teacher_id)
  {
    $prices = TeacherSubjectPrice::where('teacher_id', $teacher_id)
      ->get();
    if (count($prices) > 0) {
      $max = $prices->max('hourly_rate');
      $min = $prices->min('hourly_rate');

      if($max === $min){
        return $max;
      }

      return $min .' - ' . $max;

    } else {
      return '0.00';
    }
  }
  public function getExperiences()
  {
    $experiences = UserDocument::where('user_id', $this->teacher_id)
      ->get();
    //dd($experiences);
    if (count($experiences) > 0) {
      $this->experiences = $experiences;
    } else {
      $this->experiences = [];
    }

  }



  public function addToFavorite()
  {

    if(!Auth::check())
    {
      return ;
    }

    Auth::user()->favoriteTeachers()->toggle([$this->class->id]);
  }

  public function getTeacherSubject()
  {
    $prices = TeacherSubjectPrice::with('subject')->where('teacher_id', $this->teacher_id)->get();
    if (count($prices) > 0) {
      $this->subject_price = $prices[0];
      return $prices;
    } else {
      return [];
    }
  }
  public function getSubjectPrice($subject_id)
  {
    $subject_price = TeacherSubjectPrice::where('teacher_id', $this->teacher_id)
      ->where('subject_id', $subject_id)
      ->first();
    if ($subject_price) {
      $this->subject_price = $subject_price;
    }
  }


  #[On('new_order')]
  public function new_order($date,$time, $id)
  {

    $this->selectedTime = $time;
    $this->selectedDate = $date;
    $this->class_id = $id ?? 0;
    $this->selectedTimeId = $id ?? 0;

    $class = TeacherGroup::with('teacher', 'subject')->find($id);
    if ($class) {
      $this->class = $class;
    }
  }


  public function updatedBooksubjectId($value)
  {
    $this->getTeacherSubjectPrice($value);
  }
  public function getTeacherSubjectPrice($subject_id)
  {

    $subject_price = TeacherSubjectPrice::where('teacher_id', $this->teacher_id)
      ->where('subject_id', $subject_id)
      ->first();
    //dd($subject_price);
    if ($subject_price) {
      $this->bookprice = $subject_price->hourly_rate;
      $this->booksubject = Subject::find($subject_id);
       $this->newprice = $subject_price->hourly_rate;
      $this->xcheck = false;
    }
  }


  public function getTeacherSubjectsprice($teacher_id) {
        $tescherSubjectsPrice = TeacherSubjectPrice::where('teacher_id', $teacher_id)->get();
        $this->teacherSubjects = $tescherSubjectsPrice;

  }






  /********************************************************************* */
    public function startBookSeat()
    {


        if (!Auth::check()) {
            $this->dispatch('paycheck', [
                'title' => 'payment check',
                'text' => 'Please login to book a lesson.',
                'icon' => 'error'
            ]);
            return;
        }
        if (!in_array(auth()->user()->role_id, [4,5])) {
            $this->dispatch('paycheck', [
                'title' => 'payment check',
                'text' => 'Only students can book a lesson .',
                'icon' => 'error'
            ]);
            return;
        }







        if(auth()->user()->role_id == 5){
            $this->parent_id = auth()->user()->id;
            $children = User::where('parent_id', auth()->user()->id)->get();
            if($children->count() > 0){
                $this->children = $children;
                $this->child_id= $children[0]->id ?? null;
                $this->dispatch('select_child',[
              'children' => $children->map(function($child) {
                return [
                    'id' => $child->id,
                    'name' => $child->name,
                    'img' => $child->img,
                ];
                 })->toArray()
                ]);

                return;
            }else{
                $this->dispatch('paycheck', [
                    'title' => 'payment check',
                    'text' => 'You have no children to enroll them in this class.',
                    'icon' => 'error'
                ]);
                return;
            }

        }


 //if student
        $this->bookSeat(new TelrPaymentService());


    }



    public function bookSeatForChild($child_id){

        if(!$child_id){
            $this->child_id = null;
            $this->dispatch('paycheck', [
                'title' => 'payment check',
                'text' => 'Please select child to enroll them in this class.',
                'icon' => 'error'
            ]);
            return;
        }
        $this->child_id = $child_id;

    //    $enrolledusers = Enrollment::where('group_id', $this->class->id)->pluck('student_id')->toArray();

    //     if (in_array($child_id, $enrolledusers)) {
    //         $this->dispatch('paycheck', [
    //             'title' => 'payment check',
    //             'text' => 'This child is already enrolled in this class.',
    //             'icon' => 'error'
    //         ]);
    //         return;
    //     }


       $this->bookSeat(new TelrPaymentService());

    }


    public function bookSeat( $telr){
 /*******************check user wallet *************************** */

    $student_id = $this->child_id ?? Auth::id();
    $teacher_id = $this->teacher_id;
    $selectedTime = $this->selectedTime;
    $selectedDate = $this->selectedDate ?? null;
    $subject_id = $this->booksubject_id ?? null;
    $amount = $this->newprice ?? 0;

    // dd($student_id, $teacher_id, $selectedTime, $selectedDate, $subject_id, $mount);





    $paymentFormWallet = $telr->checkWallet([
            'amount' => $amount ?? 0,
            'currency' => 'SAR',
            'description' => 'Book a private lesson' ?? '',
            'lesson_id' => null,
            'type' => Transaction::TYPE_BOOK_PRIVATE_LESSON,
            'from_user_id' => Auth::id(),
            'to_user_id' => $teacher_id,
            'payment_method' => 'wallet',
            'student_id' => $student_id ?? null,
            'lesson_time' => $selectedTime ?? null,
            'lesson_date' => $selectedDate ?? null,
            'subject_id' => $subject_id ?? null,
            'duration' => $this->classperiod ?? 60,
            'class_notes'=>$this->class_notes ?? null,

         ]);

//if true
  if($paymentFormWallet=='OK'){
    $this->dispatch('booked_from_wallet', [
        'title' => 'Booked From Wallet',
        'text' => 'You have enough balance in your wallet to book this class.',
        'icon' => 'success'
    ]);
    return;
  }

/************************telrpayment*********************** */
        $payment = $telr->createPayment([
            'cart_id' => 'cart_' . time() . '_' . $teacher_id,
            'amount' => $amount ?? 0,
            'currency' => 'SAR',
            'description' => 'Book a private lesson' ?? '',
            'lesson_id' => null,
            'type' => Transaction::TYPE_BOOK_PRIVATE_LESSON,
            'from_user_id' => Auth::id(),
            'to_user_id' => $teacher_id,
            'payment_method' => 'telr',
            'student_id' => $student_id ?? null,
            'lesson_time' => $selectedTime ?? null,
            'lesson_date' => $selectedDate ?? null,
            'subject_id' => $subject_id ?? null,
            'duration' => $this->classperiod ?? 60,
            'class_notes'=>$this->class_notes ?? null,

        ]);

        //dd($payment);
        if ($payment['success']) {
            return redirect($payment['url']);
        }
    }






        public function addToMyFavourite($teacherId)
    {


        //  dd($teacherId);
        if (!Auth::check()) {
            $this->dispatch('addtofavourite', [
                'title' => 'add to favourits',
                'text' => 'Please login to add to favorite.',
                'icon' => 'error'
            ]);
            return;
        }
        if (!in_array(auth()->user()->role_id, [4, 5])) {
            $this->dispatch('addtofavourite', [
                'title' => 'add to favourits',
                'text' => 'Only students & parents can add to favorite.',
                'icon' => 'error'
            ]);
            return;
        }

        if (!$teacherId) {
            $this->dispatch('addtofavourite', [
                'title' => 'add to favourits',
                'text' => 'Invalid teacher.',
                'icon' => 'error'
            ]);
            return;
        }
        if ($teacherId == auth()->user()->id) {
            $this->dispatch('addtofavourite', [
                'title' => 'add to favourits',
                'text' => 'You cannot add yourself to favorites.',
                'icon' => 'error'
            ]);
            return;
        }

        $existing = UserFavorite::where('favoriter_id', auth()->user()->id)
            ->where('favorited_id', $teacherId)
            ->first();
        if ($existing) {

            $existing->delete();
            $this->dispatch('addtofavourite', [
                'title' => 'remove from favourits',
                'text' => 'Teacher has been removed from your favorites.',
                'icon' => 'error'
            ]);
        } else {

            UserFavorite::create([
                'favoriter_id' => auth()->user()->id,
                'favorited_id' => $teacherId,
            ]);


            $this->dispatch('addtofavourite', [
                'title' => 'add to favourits',
                'text' => 'Teacher has been added to your favorites.',
                'icon' => 'success'
            ]);
        }

        // auth()->user()->favorites()->create([
        //     'favorited_id' => $teacherId,
        // ]);


    }











public function modalbookLesson(){


     if(!$this->selectedTime && !$this->selectedTimeId){
        $this->dispatch('unauth',message: 'Please select a time to book a lesson.');
        return;
     }


    if(Auth::check()){
      if(!in_array(auth()->user()->role_id,[4,5] )){
        $this->dispatch('unauth',message: 'Only students & parents can book lesson.');
        return;
      }

    }else{
       $this->dispatch('unauth',message: 'Please login to book a lesson.');
       return;
    }
    $this->dispatch('open_new_order_modal');
    $this->dispatch('new_order',date:$this->selectedDate, time: $this->selectedTime, id: $this->selectedTimeId);

}








}
