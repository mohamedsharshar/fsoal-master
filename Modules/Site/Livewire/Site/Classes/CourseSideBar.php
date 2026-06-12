<?php

namespace Modules\Site\Livewire\Site\Classes;

use App\Models\Curriculum;
use App\Models\Enrollment;
use App\Models\Stage;
use App\Models\TeacherGroup;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Services\TelrPaymentService;

class CourseSideBar extends Component
{

    public $class;
    public $children=[],$child_id, $parent_i,$book=true;

    public function addToFavorite()
    {
        if (!Auth::check()) {
            return;
        }
        Auth::user()->favoriteClasses()->toggle([$this->class->id]);
    }


   public function mount(){

    if($this->class){
        $enrolledusers = Enrollment::where('group_id', $this->class->id)->pluck('student_id')->toArray();
        if (auth()->check() && in_array(auth()->user()?->id, $enrolledusers)) {
            $this->book=false;
        }
    }
        //dd($this->book);
   }


    public function render()
    {
        //dd($this->class);
        return view('site::livewire.site.classes.course-side-bar');
    }






    public function checkBookSeat($class_id)
    {

        $class = TeacherGroup::find($class_id);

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
        if (!$class) {
            $this->dispatch('paycheck', [
                'title' => 'payment check',
                'text' => 'Invalid class .',
                'icon' => 'error'
            ]);
            return;
        }

        $this->class = $class;

        $enrolledusers = Enrollment::where('group_id', $class_id)->pluck('student_id')->toArray();

        if (in_array(auth()->user()->id, $enrolledusers)) {
            $this->dispatch('paycheck', [
                'title' => 'payment check',
                'text' => 'You are already enrolled in this class.',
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
        $this->bookSeat($this->class->id,new TelrPaymentService());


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

       $enrolledusers = Enrollment::where('group_id', $this->class->id)->pluck('student_id')->toArray();

        if (in_array($child_id, $enrolledusers)) {
            $this->dispatch('paycheck', [
                'title' => 'payment check',
                'text' => 'This child is already enrolled in this class.',
                'icon' => 'error'
            ]);
            return;
        }


       $this->bookSeat($this->class->id,new TelrPaymentService());

    }


    public function bookSeat($class_id, $telr){
 /*******************check user wallet *************************** */

    $student_id = $this->child_id ?? Auth::id();
    $class = TeacherGroup::find($class_id);

    $paymentFormWallet = $telr->checkWallet([
            'amount' => $class->price_per_student ?? 0,
            'currency' => 'SAR',
            'description' => 'Book seat in class ' . $class->title ?? '',
            'lesson_id' => $class_id,
            'type' => Transaction::TYPE_BOOK_LESSON,
            'from_user_id' => Auth::id(),
            'to_user_id' => $class->teacher_id,
            'payment_method' => 'wallet',
            'student_id' => $student_id,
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
            'cart_id' => 'cart_' . time() . '_' . $class_id,
            'amount' => $class->price_per_student ?? 0,
            'currency' => 'SAR',
            'description' => 'Book seat in class ' . $class->title ?? '',
            'lesson_id' => $class_id,
            'type' => Transaction::TYPE_BOOK_LESSON,
            'from_user_id' => Auth::id(),
            'to_user_id' => $class->teacher_id,
            'payment_method' => 'telr',
            'student_id' => $student_id,
        ]);

        //dd($payment);
        if ($payment['success']) {
            return redirect($payment['url']);
        }
    }




}
