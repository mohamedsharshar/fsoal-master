<?php

namespace Modules\Payment\Filament\Resources\WalletAdjustmentResource\Pages;

use App\Models\Transaction;
use App\Models\User;
use App\Models\UserBalance;
use Modules\Auth\Emails\TopUpWalletMail;
use Modules\Payment\Filament\Resources\WalletAdjustmentResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

use function Symfony\Component\String\b;

class CreateWalletAdjustment extends CreateRecord
{
    protected static string $resource = WalletAdjustmentResource::class;

    public function mutateFormDataBeforeCreate(array $data): array
    {

        $wallet = UserBalance::firstOrCreate([
            'user_id' => $data['to_user_id']
        ]);

        $transaction = Transaction::create([
            'from_user_id' => Auth::id(),
            'amount' => $data['amount'],
            'to_user_id' => $data['to_user_id'],
            'type' => $data['type'],
            'description' => $data['note'],
            'old_balance' => $wallet->balance_money,
            'new_balance' => $wallet->balance_money + $data['amount'],
            'status' => Transaction::STATUS_PENDING,
        ]);

        //WHEN PAYMENT IS DONE
        $transaction->update([
            'status' => Transaction::STATUS_COMPLETED,
            'new_balance' => $wallet->balance_money + $data['amount'],
        ]);

        switch ($data['type']) {
            case Transaction::TYPE_WALLET_TOPUP:
                $wallet->update([
                    'balance_money' => $wallet->balance_money + $transaction->amount,
                ]);
                break;
            case Transaction::TYPE_ADD_BONUS:
                $wallet->update([
                    'bonuses' => $transaction->amount,
                    'bonus_expiry' => $data['expiry_date']
                ]);
                break;
        }

        $user = User::find($data['to_user_id']);

        $amount = [
            'balance' => $data['type'] == Transaction::TYPE_WALLET_TOPUP ? $data['amount'] : 0,
            'bonus' => $data['type'] == Transaction::TYPE_ADD_BONUS ? $data['amount'] : 0,
        ];

        //Mail::to($user->email)->send(new TopUpWalletMail($user, $data['amount'], $data['bonus'], $transaction->new_balance, $amount));

        return [];
    }
}
