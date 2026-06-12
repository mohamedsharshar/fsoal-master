<?php

namespace Modules\Site\Livewire\Site\Payments;

use App\Models\Enrollment;
use App\Models\SubscriptionPlan;
use App\Models\TeacherGroup;
use App\Models\Transaction;
use App\Models\UserBalance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Index extends Component
{

    public $coupon_code = '';
    public $id;
    public $type;
    public $return_policy;
    public $search = '';

    public $save_card_data;

    public $full_name = '';
    public $card_number = '';
    public $expire_date = '';
    public $ver_code = '';
    public $payment_method = 'card';
    public $statusMessage = '';

    // public function apply_coupon()
    // {

    // }

    public function apply_payment()
    {

        $data = $this->validate([
            'payment_method' => 'bail|required|in:card,paypal',
            'full_name' => 'bail|required|string|regex:/[A-z]/',
            'card_number' => 'bail|required|string|regex:/[0-9]/',
            'expire_date' => 'bail|required',
            'ver_code' => 'bail|required|string|regex:/[0-9]/',
        ]);

        debugbar()->info($data);

        $id = $this->id;


        try {
            // DB::beginTransaction();

            $balance = UserBalance::firstOrCreate([
                'user_id' => Auth::id(),
            ]);
            if ($this->type == 'plan') {
                $record = SubscriptionPlan::findOrFail($id);
                $record = $record->price_per_month;
                $paidFor = [
                    'subscription_id' => $id,
                ];

                $balance->balance_minutes += $record->hours_included * 60;
                $balance->save();
            } else {
                $record = TeacherGroup::findOrFail($id);
                $amount = $record->price_per_student;

                $amount = $record->discount_amount ? ($record->price_per_student - $record->discount_amount) : $record->price_per_student + 1.15 * $record->price_per_student;

                Enrollment::create([
                    'student_id' => Auth::id(),
                    'teacher_id' => $record->teacher_id,
                    'group_id' => $id,
                    'joined_at' => now(),
                    'status' => 2,
                ]);

                $paidFor = [
                    'lesson_id' => $id,
                    'to_user_id' => $record->teacher_id,
                ];

                $teacherBalance = UserBalance::firstOrCreate([
                    'user_id' => $record->teacher_id,
                ]);

                $paidFor['old_balance'] = $teacherBalance->balance_money;
                
                // if ($balance->minutes >= $record->duration_minutes) {
                //     $balance->minutes -= $balance->balance_minutes;
                //     $balance->save();
                // }

                if($balance->bonus >= $amount)
                {
                    $balance->bonus -= $amount;
                    $balance->save();
                } else if($balance->balance_money >= $amount) {
                    $balance->balance_money -= $amount;
                    $balance->save();
                } else {
                    $this->statusMessage = 'You don\'t have enough balance';
                    return;
                }

                $teacherBalance->balance_money += $record->balance_money;
                $teacherBalance->save();

                // $record->capacity -= 1;
                $record->save();

                $paidFor['new_balance'] = $teacherBalance->balance_money;

            }

            Transaction::create([
                'from_user_id' => Auth::id(),
                'amount' => $amount,
                'payment_method' => $this->payment_method,
                ...$paidFor,
            ]);

            // DB::commit();

            $this->reset('full_name', 'card_number', 'expire_date', 'ver_code');
            $this->statusMessage = __('ms_lang.class_enrolled_successfully');
        } catch (\Throwable $th) {
            DB::rollback();
            debugbar()->info($th);
            throw $th;
        }
    }

    public function render()
    {
        return view('site::livewire.site.payments.index')
            ->layout('site::livewire.site.layouts.app');
    }
}
