<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\TransactionCollection;
use App\Models\Transaction;
use App\Models\UserBalance;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class WalletController extends Controller
{

    use ApiResponse;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $user = Auth::guard('api')->user();
        $balance = $user->balance()->firstOrCreate();
        $transactionsQuery = Transaction::query()
            ->where('to_user_id', $user->id)
            ->orWhere('from_user_id', $user->id);

        if ($request->type) {
            $transactionsQuery->where('type', $request->type);
        }

        if ($request->status) {
            $transactionsQuery->where('status', $request->status);
        }

        $transactions = $transactionsQuery->paginate(10);

        $results = [
            'total_balance' => $balance->balance_money + $balance->bonus,
            'bonus' => $balance->bonuses ?: 0,
            'pending_balance' => $transactionsQuery->where('status', Transaction::STATUS_PENDING)->sum('amount'),
            'invite_balance' => $transactionsQuery->where('type', Transaction::TYPE_REFERRAL_EARN)->sum('amount'),
        ];

        return $this->success($results);
    }

    public function transactions(Request $request)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $user = Auth::guard('api')->user();

        $childrenIds = $user->children()->pluck('id')->toArray();

        $transactionsQuery = Transaction::query()
            ->with([
                'user',
                'reciever',
            ])
            ->whereIn('to_user_id', [$user->id, ...$childrenIds])
            ->orWhereIn('from_user_id', [$user->id, ...$childrenIds]);

        if ($request->type) {
            $transactionsQuery->where('type', $request->type);
        }

        if ($request->status) {
            $status = Transaction::getStatusMatch($request->status);
            $transactionsQuery->where('status', $status);       
        }

        $transactionsQuery->orderBy($request->sortBy ?: 'created_at', $request->sortDir ?: 'desc');

        $results = $transactionsQuery->paginate(10);

        if ($results->isEmpty()) {
            return $this->success((object) [], __('ms_lang.no_results_found'));
        }

        return $this->success(new TransactionCollection($results));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('api::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $validator = Validator::make($request->all(), [
            'amount' => 'required|integer',
            'payment_method' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 200);
        }

        $data = $validator->getData();

        $user = Auth::guard('api')->user();

        DB::beginTransaction();

        $wallet = UserBalance::where('user_id', Auth::id())->first();

        $transaction = Transaction::create([
            'to_user_id' => Auth::id(),
            'status' => Transaction::STATUS_PENDING,
            'type' => Transaction::TYPE_WALLET_TOPUP,
            // 'bank_account_id' => $this->data['selectedBank'],
            'amount' => $data['amount'] - 5,
            'fees' => 5,
            'old_balance' => $wallet->balance_money,
        ]);

        // DB::commit();

        // DB::beginTransaction();

        $wallet->balance_money += $data['amount'];

        if ($data['amount'] >= 500) {
            $wallet->bonuses += $data['amount'] * 0.1;
            $wallet->bonuses_expiry = now()->addMonth();
        }

        $wallet->save();

        $transaction->update([
            'new_balance' => $wallet->balance_money,
            'status' => Transaction::STATUS_COMPLETED,
        ]);

        DB::commit();

        return $this->index($request);
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('api::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('api::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}
}
