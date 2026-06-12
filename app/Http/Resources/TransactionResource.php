<?php

namespace App\Http\Resources;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class TransactionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $auth = Auth::guard('api')->user();

        return [
            'user_type' => $this->from_user_id == $auth->id
                ? 'sender'
                : 'reciever',

            'number'         => $this->number,
            'created_at'     => $this->created_at,
            'type'           => Transaction::types()[$this->type] ?? __('ms_lang.Unknown'),
            'description'    => $this->description,
            'amount'         => number_format($this->amount, 2),
            'payment_method' => $this->payment_method,
            'bonus'          => $this->bonus,
            'fees'           => $this->fees,
            'status'         => match ($this->status) {
                Transaction::STATUS_COMPLETED => Transaction::STATUS_COMPLETED,
                Transaction::STATUS_FAILED => Transaction::STATUS_FAILED,
                Transaction::STATUS_PENDING => Transaction::STATUS_PENDING,
                Transaction::STATUS_IN_PROGRESS => Transaction::STATUS_IN_PROGRESS,
            },
        ];
    }
}
