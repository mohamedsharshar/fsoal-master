<?php

namespace Modules\Auth\Emails;

use App\Models\TeacherGroup;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class TopUpWalletMail extends Mailable
{
    use Queueable, SerializesModels;
    public $user;
    public $amount;
    public $bonus;
    public $totalBalance;
    public $balanceDetails;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, float $amount, float $bonus, $totalBalance, $balanceDetails)
    {
        $this->user = $user;
        $this->amount = $amount;
        $this->bonus = $bonus;
        $this->totalBalance = $totalBalance;
        $this->balanceDetails = $balanceDetails;
    }


    /**
     * Build the message.
     */
    public function build(): self
    {
        return $this->subject(__('ms_lang.top_up_wallet_email_subject'))
                    ->view('auth::emails.top-up-wallet')
                    ->with([
                        'user' => $this->user,
                        'amount' => $this->amount,
                        'bonus' => $this->bonus,
                        'total' => $this->totalBalance,
                        'details' => $this->balanceDetails,
                    ]);
    }
}
