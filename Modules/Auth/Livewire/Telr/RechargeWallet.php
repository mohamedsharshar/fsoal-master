<?php

namespace Modules\Auth\Livewire\Telr;

use App\Models\Transaction;
use Livewire\Component;
use App\Services\TelrPaymentService;
use Illuminate\Support\Facades\Auth;

class RechargeWallet extends Component
{

    public $amount;


    public function mount($amount,TelrPaymentService $telr)
    {

       $this->amount = request()->query('amount');


        $payment = $telr->createPayment([
            'cart_id' => 'cart_' . time() . '_' . Auth::id(),
            'amount' => $this->amount ?? 0,
            'currency' => 'SAR',
            'description' => 'Recharge my wallet' ?? '',
            'lesson_id' => null,
            'type' => '10',
            'from_user_id' => Auth::id(),
            'to_user_id' => Auth::id(),
            'payment_method' => 'telr',
            'student_id' => $student_id ?? null,
            'lesson_time' => $selectedTime ?? null,
            'lesson_date' => $selectedDate ?? null,
            'subject_id' => $subject_id ?? null,
        ]);

        //dd($payment);
        if ($payment['success']) {
            return redirect($payment['url']);
        }


    }







    public function render()
    {
        return view('auth::livewire.telr.recharge-wallet');
    }














}
