<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\TeacherAvailability;
use App\Models\TeacherGroup;
use App\Models\Transaction;
use App\Models\UserBalance;
use App\Models\UserCurriculumSubject;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class TelrPaymentService
{
    protected $storeId;
    protected $authKey;

    public function __construct()
    {
        $this->storeId = config('services.telr.store_id');
        $this->authKey = config('services.telr.auth_key');
    }

    public function createPayment(array $data)
    {

        // dd($data);
        $ref = $data['payment_method'] ?? 'telr';
        $transaction_id = $this->savePaymentInTransaction($ref, $data);


        //dd($transaction_id);
        $payload = [
            'method' => 'create',
            'store' => $this->storeId,
            'authkey' => $this->authKey,
            'framed' => 0,
            'order' => [
                'cartid' => $data['cart_id'] ?? Str::random(5),
                'test' => false,
                // 'test' => $data['test'] ?? 1,
                'amount' => $data['amount'],
                'currency' => 'SAR',
                'description' => $data['description'] ?? 'Payment',
            ],
            'return' => [
                'authorised' => route('telr.success'),
                'declined' => route('telr.declined'),
                'cancelled' => route('telr.cancelled'),
            ],
            'customer' => [
                'ref' => Auth::id() ?? Str::random(5),
                'email' => Auth::user()?->email ?? 'noemail@example.com',
                'name' => [
                    'title' => 'Mr',
                    'forenames' => Auth::user()?->name ?? 'user_name',
                    'surname' => Auth::user()?->name ?? 'sur_name',
                ],
                'address' => [
                    'line1' => Auth::user()?->addresses[0]?->adress_line1 ?? 'not address line 1',
                    'line2' => '',
                    'line3' => '',
                    'city' => Auth::user()?->addresses[0]?->city ?? 'default city',
                    'state' => Auth::user()?->addresses[0]?->state ?? 'default state',
                    'country' => /*Auth::user()?->addresses[0]?->country ??*/ 'EG',
                    'areacode' => Auth::user()?->addresses[0]?->postal_code ?? '12345',
                ],
                'phone' => Auth::user()?->addresses[0]?->phone
                    ?? Auth::user()?->phone
                    ?? '1234567890',
            ],
        ];


        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->post('https://secure.telr.com/gateway/order.json', $payload);

        //dd($response->body());

        if ($response->successful()) {
            // dd($data['class_notes']);
            $body = $response->json();
            $ref = $body['order']['ref'] ?? null;
            $transaction = Transaction::find($transaction_id);
            $transaction->telr_ref = $ref ?? null;
            $transaction->save();


            session([
                'telr_ref' => $ref,
                'transaction_id' => $transaction_id ?? null,
                'telr_saved_time' => time(),
                'student_id' => $data['student_id'] ?? Auth::id(),
                'lesson_time' => $data['lesson_time'] ?? null,
                'lesson_date' => $data['lesson_date'] ?? null,
                'subject_id' => $data['subject_id'] ?? null,
                'duration' => $data['duration'] ?? null,
                'class_notes' => $data['class_notes'] ?? null,
            ]);

            // $this->savePaymentInTransaction($body, $data,);
            return [
                'success' => true,
                'url' => $body['order']['url'] ?? null,
                // 'ref' => $body['order']['ref'] ?? null,
                'response' => $body,
            ];
        }

        return [
            'success' => false,
            'error' => $response->body(),
        ];
    }

    /**************************************************************************** */
    public function verifyPayment($ref)
    {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->post('https://secure.telr.com/gateway/order.json', [
            'method' => 'check',
            'store' => $this->storeId,
            'authkey' => $this->authKey,
            'order' => [
                'ref' => $ref,
            ],
        ]);

        return $response->json();
    }



    /************************************************************ */

    public function checkWallet($walletData)
    {
        $ref = $walletData['payment_method'] ?? 'wallet';
        $res = $this->savePaymentInTransaction($ref, $walletData);
        return $res;
    }
    /********************************************************** */
    // public function savePaymentInTransaction(array $telrResponse, array $orderData): void
    public function savePaymentInTransaction($ref, array $orderData)
    {

        $to_user_wallet = UserBalance::where('user_id', $orderData['to_user_id'])->first();
        $from_user_wallet = UserBalance::where('user_id', $orderData['from_user_id'])->first();

        if (!$to_user_wallet) {
            $to_user_wallet = UserBalance::create([
                'user_id' => $orderData['to_user_id'],
                'balance_money' => 0,
            ]);
        }

        if (!$from_user_wallet) {
            $from_user_wallet = UserBalance::create([
                'user_id' => $orderData['from_user_id'],
                'balance_money' => 0,
            ]);
        }

        $to_user_old_balance = $to_user_wallet->balance_money ?? 0;
        $from_user_old_balance = $from_user_wallet->balance_money ?? 0;



        // $transaction = new Transaction();

        // $transaction->user_id = auth()->id();
        // $transaction->type = $orderData['type'] ?? null;
        // $transaction->amount = $orderData['amount'] ?? 0; //
        // $transaction->status = 0;
        // $transaction->payment_method = $orderData['payment_method'] ?? null;; // or wallet
        // $transaction->lesson_id = $orderData['lesson_id'] ?? null;
        // $transaction->description = $orderData['description'] ?? 'Telr Payment';
        // $transaction->lesson_id = $orderData['lesson_id'] ?? null;
        // $transaction->subscription_id = $orderData['subscription_id'] ?? null;
        // $transaction->from_user_id = $orderData['from_user_id'] ?? null;
        // $transaction->to_user_id = $orderData['to_user_id'] ?? null;
        // $transaction->telr_ref = $ref ?? null;
        // $transaction->telr_cart_id = null;
        // $transaction->telr_status = 'unpaid';

        // $transaction->old_balance = $from_user_old_balance;
        // $transaction->new_balance = $from_user_old_balance;
        // $transaction->to_user_old_balance = $to_user_old_balance;
        // $transaction->to_user_new_balance = $to_user_old_balance;
        // $transaction->save();




        /************* check if user can pay from wallet ************************** */

        $current_balance = $from_user_wallet->balance_money;
        if (
            $from_user_wallet->bonuses > 0 &&
            $from_user_wallet->bonuses_expiry &&
            Carbon::parse($from_user_wallet->bonuses_expiry)->isFuture()
        ) {
            $current_balance = $from_user_wallet->bonuses + $current_balance;
        }

        if (
            $orderData['payment_method'] == 'wallet' &&
            $current_balance >= $orderData['amount']
        ) {
            $transaction = new Transaction();

            $transaction->user_id = auth()->id();
            $transaction->type = $orderData['type'] ?? null;
            $transaction->amount = $orderData['amount'] ?? 0; //
            $transaction->status = Transaction::STATUS_PENDING;
            $transaction->payment_method = $orderData['payment_method'] ?? 'wallet';; // or wallet
            $transaction->lesson_id = $orderData['lesson_id'] ?? null;
            $transaction->description = $orderData['description'] ?? 'Telr Payment';
            $transaction->lesson_id = $orderData['lesson_id'] ?? null;
            $transaction->subscription_id = $orderData['subscription_id'] ?? null;
            $transaction->from_user_id = $orderData['from_user_id'] ?? null;
            $transaction->to_user_id = $orderData['to_user_id'] ?? null;
            $transaction->telr_ref = $ref ?? null;
            $transaction->telr_cart_id = null;
            $transaction->telr_status = 'unpaid';

            $transaction->old_balance = $from_user_old_balance;
            $transaction->new_balance = $from_user_old_balance;
            $transaction->to_user_old_balance = $to_user_old_balance;
            $transaction->to_user_new_balance = $to_user_old_balance;
            $transaction->save();

            /**************************if from user has bounsssssss********** */
            if (
                $from_user_wallet->bonuses > 0 &&
                $from_user_wallet->bonuses_expiry &&
                Carbon::parse($from_user_wallet->bonuses_expiry)->isFuture()
            ) {
                $bounus = $from_user_wallet->bonuses;
                $amount = $transaction->amount;

                if ($amount <= $bounus) {
                    $from_new_balance = $from_user_wallet->balance_money;
                    $from_user_wallet->update([
                        'bonuses' => $from_user_wallet->bonuses - $amount,
                        'balance_money' => $from_new_balance,
                    ]);
                } else {

                    $allmoney = $from_user_wallet->bonuses + $from_user_wallet->balance_money;
                    $from_new_balance =  $allmoney - $amount;
                    $from_user_wallet->update([
                        'bonuses' => 0,
                        'balance_money' => $from_new_balance,
                    ]);
                }
            } else { ////////////////////////if user has no bounsssssss********** */
                $from_new_balance = $from_user_wallet->balance_money - $transaction->amount;
                $from_user_wallet->update([
                    'balance_money' => $from_new_balance,
                    'bonuses' => 0,
                ]);
            }
            /***************************update to user balance **************************************** */
            $to_new_balance = $to_user_wallet->balance_money + $transaction->amount;
            $to_user_wallet->update([
                'balance_money' => $to_new_balance,
            ]);
            /************************update transaction ************************** */
            $transaction->update([
                'old_balance' => $from_user_old_balance,
                'new_balance' => $from_new_balance,
                'to_user_old_balance' => $to_user_old_balance,
                'to_user_new_balance' => $to_new_balance,
                'telr_status' => '',
                'status' => Transaction::STATUS_COMPLETED,
            ]);

            ///booking

            if ($transaction->type == 8) { //booked lesson
                Enrollment::create([
                    'student_id' => $orderData['student_id'] ?? Auth::id(),
                    'teacher_id' => $transaction->to_user_id,
                    'group_id' => $transaction->lesson_id,
                    'joined_at' => now(),
                    'confirmed_at' => now(),
                    'status' => 2,
                    'notes' => $orderData['class_notes'] ?? null,

                ]);
            }


            if ($transaction->type == 9) { // booked private lesson

                // 1️⃣ Create teacher availability
                TeacherAvailability::create([
                    'teacher_id' => $transaction->to_user_id,
                    'is_active' => 1,
                    'date' => $orderData['lesson_date'] ?? null,
                    'from_time' => $orderData['lesson_time'] ?? null,
                    'to_time' => isset($orderData['lesson_time'])
                        ? Carbon::parse($orderData['lesson_time'])->addMinutes(60)->format('H:i:s')
                        : null,
                ]);

                // 2️⃣ Get teacher curriculum data (for grade/stage)
                $cr = UserCurriculumSubject::where([
                    'user_id' => $transaction->to_user_id,
                    'subject_id' => $orderData['subject_id'] ?? null,
                ])->first();

                $stage_id = $cr ? $cr->stage_id : 0;

                // 3️⃣ Create teacher group (private lesson session)
                $group = TeacherGroup::create([
                    'teacher_id' => $transaction->to_user_id,
                    'title' => json_encode('Private Lesson'),
                    'price_per_student' => $transaction->amount,
                    'status' => 'published',
                    'class_start_time' => isset($orderData['lesson_date'], $orderData['lesson_time'])
                        ? Carbon::parse($orderData['lesson_date'] . ' ' . $orderData['lesson_time'])
                        : now(),
                    'subject_id' => $orderData['subject_id'] ?? null,
                    'language' => app()->getLocale(),
                    'duration_minutes' => 60,
                    'short_description' => json_encode('Private lesson booked by student'),
                    'currency' => 'SAR',
                    'max_students' => 2,
                    'min_students' => 0,
                    'type' => 'private',
                    'slug' => 'private-lesson-' . Str::random(6),
                    'grade_level_id' => $stage_id,
                    'class_title' => json_encode('Private Lesson'),
                    'class_notes' => json_encode([app()->getLocale() => $orderData['class_notes'] ?? null])

                ]);

                // 4️⃣ Create enrollment (connects student to this private class)
                Enrollment::create([
                    'student_id' => $orderData['student_id'] ?? Auth::id(),
                    'teacher_id' => $transaction->to_user_id,
                    'group_id' => $group->id, // ✅ use the new group ID
                    'joined_at' => now(),
                    'confirmed_at' => now(),
                    'status' => 2,
                    'notes' => $orderData['class_notes'] ?? null,

                ]);
            }




            return 'OK';
        } elseif ($orderData['payment_method'] == 'telr') {
            /************************************************************************************** */

            /////////////////////////////use telr payment////////////////////////////////////////////////
            $transaction = new Transaction();

            $transaction->user_id = auth()->id();
            $transaction->type = $orderData['type'] ?? null;
            $transaction->amount = $orderData['amount'] ?? 0; //
            $transaction->status = 0;
            $transaction->payment_method = $orderData['payment_method'] ?? 'telr'; // or wallet
            $transaction->lesson_id = $orderData['lesson_id'] ?? null;
            $transaction->description = $orderData['description'] ?? 'Telr Payment';
            $transaction->lesson_id = $orderData['lesson_id'] ?? null;
            $transaction->subscription_id = $orderData['subscription_id'] ?? null;
            $transaction->from_user_id = $orderData['from_user_id'] ?? null;
            $transaction->to_user_id = $orderData['to_user_id'] ?? null;
            $transaction->telr_ref = $ref ?? null;
            $transaction->telr_cart_id = null;
            $transaction->telr_status = 'unpaid';

            $transaction->old_balance = $from_user_old_balance;
            $transaction->new_balance = $from_user_old_balance;
            $transaction->to_user_old_balance = $to_user_old_balance;
            $transaction->to_user_new_balance = $to_user_old_balance;
            $transaction->save();


            return $transaction->id;
        }
    }
}
