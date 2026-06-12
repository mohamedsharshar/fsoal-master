<?php

namespace Modules\Auth\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PayoutRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $userName;
    public $amount;
    public $paymentMethod;
    public $serviceFee;
    public $netAmount;

    public function __construct($userName, $amount, $paymentMethod, $serviceFee, $netAmount)
    {
        $this->userName = $userName;
        $this->amount = $amount;
        $this->paymentMethod = $paymentMethod;
        $this->serviceFee = $serviceFee;
        $this->netAmount = $netAmount;
    }

    public function build()
    {
        return $this->subject('طلب سحب أرباح - تم استلام طلبك')
                    ->view('auth::emails.payout-request')
                    ->with([
                        'userName' => $this->userName,
                        'amount' => $this->amount,
                        'paymentMethod' => $this->paymentMethod,
                        'serviceFee' => $this->serviceFee,
                        'netAmount' => $this->netAmount,
                    ]);
    }
}