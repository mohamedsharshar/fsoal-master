<?php

namespace Modules\Auth\Livewire\Telr;

use App\Models\Enrollment;
use App\Models\TeacherAvailability;
use App\Models\TeacherGroup;
use App\Models\Transaction;
use App\Models\UserBalance;
use App\Models\UserCurriculumSubject;
use Livewire\Component;
use App\Services\TelrPaymentService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Str;
class SuccessCallback extends Component
{

       public $ref;
       public $cartId;






    public function render()
    {
        return view('auth::livewire.telr.success-callback')
        ->layout('auth::layouts.app');
    }






        public function mount(TelrPaymentService $telr)
        {
            // $this->ref = Request::get('ref');
            // $this->cartId = Request::get('cartId');


            $telrRef = session('telr_ref');
            $transactionId = session('transaction_id');
            $studentId = session('student_id');
            $lesssonTime = session('lesson_time') ?? null;
            $lessonDate = session('lesson_date') ?? null;
            $subjectId = session('subject_id') ?? null;
            $savedTime = session('telr_saved_time');
            $duration  = session('duration');
            $class_notes = session('class_notes');


            if(!$telrRef || !$transactionId ){
                return redirect()->route('not_found');
            }


            $callbackdata =$telr->verifyPayment($telrRef);
            $paymentType = $callbackdata['order']['card']['type'] ?? 'unknown';
            $paymentStatus = $callbackdata['order']['status']['text'] ?? 'unknown';
            $paymentCartId = $callbackdata['order']['cartid'] ?? 'unknown';


            $transaction = Transaction::find($transactionId);
            $amount = $transaction->amount;

            $to_user_wallet = UserBalance::firstOrCreate([
                'user_id' => $transaction->to_user_id,
            ]);
            $from_user_wallet = UserBalance::firstOrCreate([
                'user_id' => $transaction->from_user_id
            ]);

            $to_user_old_balance = $to_user_wallet->balance_money ?? 0;
            $from_user_old_balance = $from_user_wallet->balance_money ?? 0;



            //فى حالة الشحن للمحفظة
if($transaction->type == 10){

            $from_user_wallet->update([
                'balance_money' => $from_user_old_balance + $amount,
            ]);


            if($transaction){
                  $transaction->update([
                      'payment_method' => $paymentType,
                      'telr_status' => $paymentStatus,
                      'telr_cart_id'=> $paymentCartId,
                      'new_balance' => $from_user_old_balance + $amount,
                      'to_user_new_balance' => $to_user_old_balance + $amount,
                      'status' => Transaction::STATUS_COMPLETED,


                  ]);
            }


}else{




            $to_user_wallet->update([
                'balance_money' => $to_user_old_balance + $amount,
            ]);


            if($transaction){
                  $transaction->update([
                      'payment_method' => $paymentType,
                      'telr_status' => $paymentStatus,
                      'telr_cart_id'=> $paymentCartId,
                      'new_balance' => $from_user_old_balance,
                      'to_user_new_balance' => $to_user_old_balance + $amount,
                      'status' => Transaction::STATUS_COMPLETED,

                  ]);
            }


}




            // $to_user_wallet->update([
            //     'balance_money' => $to_user_old_balance + $amount,
            // ]);


            // if($transaction){
            //       $transaction->update([
            //           'payment_method' => $paymentType,
            //           'telr_status' => $paymentStatus,
            //           'telr_cart_id'=> $paymentCartId,
            //           'new_balance' => $from_user_old_balance,
            //           'to_user_new_balance' => $to_user_old_balance + $amount,
            //       ]);
            // }

/*********************************** create enroll************************************************** */

              if($transaction->type == 8){ //booked lesson
                Enrollment::create([
                        'student_id' => $studentId ?? Auth::id(),
                        'teacher_id' => $transaction->to_user_id,
                        'group_id' => $transaction->lesson_id,
                        'joined_at' => now(),
                        'confirmed_at' => now(),
                        'status' => 2,
                        'notes'=>$class_notes ?? null,

                    ]);
              }






if ($transaction->type == 9) { // booked private lesson


    // 1️⃣ Create teacher availability
    TeacherAvailability::create([
        'teacher_id' => $transaction->to_user_id,
        'is_active' => 1,
        'date' => $lessonDate ?? null,
        'from_time' => $lesssonTime ?? null,
        'to_time' => isset($lesssonTime)
            ? Carbon::parse($lesssonTime)->addMinutes($duration)->format('H:i:s')
            : null,
    ]);

    // 2️⃣ Get teacher curriculum data (for grade/stage)
    $cr = UserCurriculumSubject::where([
        'user_id' => $transaction->to_user_id,
        'subject_id' => $subjectId ?? null,
    ])->first();

    $stage_id = $cr ? $cr->stage_id : 0;

    // 3️⃣ Create teacher group (private lesson session)
    $group = TeacherGroup::create([
        'teacher_id' => $transaction->to_user_id,
        'title' => json_encode('Private Lesson'),
        'price_per_student' => $transaction->amount,
        'status' => 'published',
        'class_start_time' => isset($lessonDate, $lesssonTime)
            ? Carbon::parse($lessonDate . ' ' . $lesssonTime)
            : now(),
        'subject_id' => $subjectId ?? null,
        'language' => app()->getLocale(),
        'duration_minutes' => $duration,
        'short_description' => json_encode('Private lesson booked by student'),
        'currency' => 'SAR',
        'max_students' => 5,
        'min_students' => 0,
        'type' => 'private',
        'slug' => 'private-lesson-' . Str::random(6),
        'grade_level_id' => $stage_id,
        'class_title' => json_encode('Private Lesson'),
        'class_notes'=> json_encode([app()->getLocale() => $class_notes ?? null])
    ]);


    Enrollment::create([
        'student_id' => $orderData['student_id'] ?? Auth::id(),
        'teacher_id' => $transaction->to_user_id,
        'group_id' => $group->id,
        'joined_at' => now(),
        'confirmed_at' => now(),
        'status' => 2,
        'notes'=> $class_notes ?? null,
    ]);
}





/*******************************delete sessions ************************** */
session()->forget(['telr_ref', 'transaction_id', 'telr_saved_time', 'student_id', 'lesson_time',
'lesson_date', 'subject_id', 'duration', 'class_notes']);





        }








}
