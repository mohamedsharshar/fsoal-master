<?php

namespace Modules\Student\Filament\Pages;

use App\Models\BonusCredit;
use App\Models\Transaction;
use App\Models\UserBalance;
use App\Models\Payout;
use Filament\Actions\Action;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\Radio;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Concerns\InteractsWithFormActions;
use Filament\Pages\Page;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\On;
use Modules\Auth\Emails\TopUpWalletMail;
use Modules\Auth\Emails\PayoutRequestMail;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Filament\Tables;
use Illuminate\Contracts\View\View;
use App\Models\BankAccount;
use Illuminate\Support\HtmlString;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Illuminate\Support\Facades\DB;

class PaymentMethodPage extends Page implements HasForms, HasActions, HasTable
{
    use InteractsWithTable, InteractsWithForms, InteractsWithFormActions, InteractsWithActions;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'modules.student.filament.pages.payment_methods';

    protected static ?string $navigationLabel = 'Wallet';
    protected static ?string $slug = 'my-wallet/payment-methods';
    protected static bool $shouldRegisterNavigation = false;

    protected static ?int $navigationSort = 1;

    public $totalBalance = 0;
    public $payoutBalance = 0;
    public $availableBalance = 0;
    public $bonus = 0;
    public $totalMinutes = 0;
    public $paidBalance = 0;
    public $pendingBalance = 0;
    public $bonusExpiry = null;
    public $walletEmpty = true;
    public $transactions = null;
    public $amount;
    public $custom_amount;
    public $to_date;
    public $payoutAmount = 0;
    public $paymentMethod = '';
    public $serviceFee = 0;
    public $netAmount = 0;
    public $showPayoutModal = false;

    public $activeTab = 'all';
    public $startDate;
    public $endDate;
    public $searchTerm = '';
    public $transactionType;


    public function mount()
    {
        $this->to_date = today()->format('Y-m-d');
        $this->loadWalletData();
        $this->startDate = now()->subMonths(6)->format('Y-m-d');
        $this->endDate = now()->format('Y-m-d');
    }

    #[On('walletUpdated')]
    public function loadWalletData()
    {
        $wallet = UserBalance::where('user_id', Auth::id())->first();
        // $transactions = Transaction::where('to_user_id', Auth::id())->whereDate('created_at', '<=', $this->to_date);

        if ($wallet) {
            $this->totalMinutes = $wallet->balance_minutes + $wallet->bonuses;
            $this->totalBalance = $wallet->balance_money;
            $this->bonus = $wallet->bonus;
            $this->bonusExpiry = $wallet->bonuses_expiry;
            $this->payoutBalance = $wallet->pending_payout_balance;
            $this->availableBalance = $wallet->balance_money - $this->payoutBalance;
            // $this->paidBalance = $transactions->where('status', Transaction::STATUS_COMPLETED)->sum('amount');
            // $this->pendingBalance = $transactions->where('status', Transaction::STATUS_PENDING)->sum('amount');
            // $this->walletEmpty = $wallet->total_balance <= 0;
            // $this->transactions = Auth::user()->transactions;
        } else {
            $this->walletEmpty = true;
        }
    }

    public function getForms(): array
    {
        return [
            // 'addAccountForm'
        ];
    }

    public function addCardForm(Form $form)
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label(__('ms_lang.bank_name'))
                    ->required(),
                TextInput::make('account_owner')
                    ->label(__('ms_lang.owner_name'))
                    ->required(),
                TextInput::make('account_number')
                    ->label(__('ms_lang.account_number'))
                    ->required(),
                TextInput::make('iban')
                    ->label(__('ms_lang.iban'))
                    ->required(),
                TextInput::make('swift')
                    ->label(__('ms_lang.swift_code'))
                    ->required(),
                Textarea::make('address')
                    ->label(__('ms_lang.bank_address'))
                    ->default(null),
            ])
            ->statePath('accountData');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.wallet');
    }

    public static function getNavigationGroup(): string
    {
        return __('ms_lang.my_wallet');
    }

    public function getTitle(): string
    {
        return '';
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Radio::make('amount')
                    ->label(__('ms_lang.amount'))
                    ->options([
                        50 => 50,
                        100 => 100,
                        250 => 250,
                        500 => 500,
                        700 => 700,
                        'custom' => __('ms_lang.custom'),
                    ])
                    ->descriptions([
                        500 => __('ms_lang.+50_bonus'),
                        700 => __('ms_lang.+70_bonus'),
                    ])
                    ->inline()
                    ->inlineLabel(false)
                    ->live(),
                TextInput::make('custom_amount')
                    ->label(__('ms_lang.amount'))
                    ->live()
                    ->numeric()
                    ->minValue(50)
                    ->maxValue(5000)
                    ->visible(fn() => $this->amount == 'custom')
                    ->helperText(fn() => $this->custom_amount >= 500 ? __('ms_lang.amount_bonus', ['amount' => $this->custom_amount * 0.1]) : __('ms_lang.bigger_500')),
            ]);
    }

    public function getFormActions(): array
    {
        return [
            Action::make("save")
                ->label(__('ms_lang.save')),
        ];
    }

    public function save()
    {
        Transaction::create([
            'user_id' => Auth::id(),
            'type' => Transaction::TYPE_WALLET_TOPUP,
            'amount' => $this->amount == 'custom' ? $this->custom_amount : $this->amount,
        ]);

        if ($this->amount === 500) {
            $bonus = 0.1 * $this->amount;
        } elseif ($this->custom_amount >= 500) {
            $bonus = 0.1 * $this->custom_amount;
        } else {
            $bonus = 0;
        }

        Auth::user()->balance()->update([
            'balance_minutes' => $this->totalMinutes + $this->amount == 'custom' ? $this->custom_amount : $this->amount,
            'bonuses' => $bonus,
            'description' => 'Top up wallet',
        ]);

        Notification::make()
            ->title(__('ms_lang.wallet_topped_up_successfully', ['totalBlanace' => $this->totalBlanace]))
            ->success()
            ->send();

        $wallet = UserBalance::where('user_id', Auth::id())->first();

        $this->totalMinutes = $wallet->balance_minutes + $wallet->bonuses;
        $this->totalBalance = $wallet->balance_money + $wallet->bonuses;
        $this->paidBalance = $wallet->balance_money;
        $this->pendingBalance = $wallet->bonuses;
        $this->walletEmpty = $wallet->total_balance <= 0;
        $this->bonusExpiry = $wallet->bonuses_expiry;
        $this->transactions = Auth::user()->transactions;

        Mail::to(Auth::user()->email)
            ->send(new TopUpWalletMail(Auth::user()->name, $this->amount, $bonus, $this->totalBalance, [$this->paidBalance, $this->pendingBalance]));
    }

    // فتح نموذج طلب السحب
    public function openPayoutModal()
    {
        if ($this->paidBalance < 100) {
            Notification::make()
                ->title(__('ms_lang.minimum_payout_required'))
                ->body(__('ms_lang.need_at_least_100'))
                ->warning()
                ->send();
            return;
        }

        $this->payoutAmount = min($this->paidBalance, 5000);
        $this->paymentMethod = 'stc_pay';
        $this->calculateServiceFee();
        $this->showPayoutModal = true;

        // Dispatch event for JavaScript
        $this->dispatch('openPayoutModal');
    }

    public function closePayoutModal()
    {
        $this->showPayoutModal = false;
        $this->reset(['payoutAmount', 'paymentMethod', 'serviceFee', 'netAmount']);
    }

    // Add this method to handle service fee calculation
    public function updatedPayoutAmount()
    {
        $this->calculateServiceFee();
        $this->dispatch('serviceFeeUpdated');
    }

    public function updatedPaymentMethod()
    {
        $this->calculateServiceFee();
        $this->dispatch('serviceFeeUpdated');
    }


    // حساب رسوم الخدمة
    public function calculateServiceFee()
    {
        if ($this->paymentMethod == 'stc_pay') {
            $this->serviceFee = 3; // رسوم ثابتة لـ STC Pay
        } else if ($this->paymentMethod == 'bank') {
            $this->serviceFee = $this->payoutAmount * 0.02; // 2% للبنك
        } else {
            $this->serviceFee = 0;
        }
        //  dd($this->serviceFee, $this->payoutAmount);
        $this->netAmount = (int)$this->payoutAmount - $this->serviceFee;
    }

    // تأكيد طلب السحب
    public function confirmPayout()
    {
        $this->validate([
            'payoutAmount' => 'required|numeric|min:100|max:' . $this->paidBalance,
            'paymentMethod' => 'required|in:stc_pay,bank',
        ]);

        try {
            // إنشاء طلب السحب
            $payout = Payout::create([
                'user_id' => Auth::id(),
                'amount' => $this->payoutAmount,
                'payment_method' => $this->paymentMethod,
                'service_fee' => $this->serviceFee,
                'net_amount' => $this->netAmount,
                'status' => Payout::STATUS_PENDING,
            ]);

            // خصم المبلغ من الرصيد
            Auth::user()->balance()->decrement('balance_money', $this->payoutAmount);


            $transactions['to_user_id'] = Auth::id();
            $transactions['from_user_id'] = 1;
            $transactions['type'] = Transaction::TYPE_PAYOUT;
            $transactions['amount'] = $this->payoutAmount;
            $transactions['status'] = Transaction::STATUS_PENDING;
            $transactions['description'] = 'طلب سحب أرباح عبر ' . ($this->paymentMethod == 'stc_pay' ? 'STC Pay' : 'البنك');
            $transactions['old_balance'] = $this->payoutAmount;
            $transactions['to_balance'] = $this->payoutAmount;
            //dd($transactions);
            $dds = Transaction::create($transactions);
            //dd($dds);
            // محاولة الاتصال بـ API مزود الدفع (هنا مثال تجريبي)
            $apiResponse = $this->processPayoutWithAPI($payout);

            if ($apiResponse['success']) {
                $payout->update([
                    'status' => Payout::STATUS_PROCESSING,
                    'payout_reference' => $apiResponse['reference_id'],
                ]);

                Notification::make()
                    ->title(__('ms_lang.payout_request_sent'))
                    ->body(__('ms_lang.payout_processing_time'))
                    ->success()
                    ->send();

                // Dispatch success event
                $this->dispatch('payoutSuccessful');
            } else {
                throw new \Exception($apiResponse['message']);
            }


            Mail::to(Auth::user()->email)
                ->send(new PayoutRequestMail(
                    Auth::user()->name,
                    $this->payoutAmount,
                    $this->paymentMethod,
                    $this->serviceFee,
                    $this->netAmount
                ));

            $this->closePayoutModal();
            $this->loadWalletData();
        } catch (\Exception $e) {

            // if (isset($payout)) {
            //     $payout->update(['status' => Payout::STATUS_FAILED, 'failure_reason' => $e->getMessage()]);

            //     Auth::user()->balance()->increment('balance_money', $this->payoutAmount);

            //     Transaction::where('to_user_id', Auth::id())
            //         ->where('type', Transaction::TYPE_PAYOUT)
            //         ->latest()
            //         ->first()
            //         ->update(['status' => Transaction::STATUS_FAILED]);
            // }

            Notification::make()
                ->title(__('ms_lang.payout_failed'))
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }
    // دمج مع API مزود الدفع (هذا مثال تجريبي)
    private function processPayoutWithAPI($payout)
    {
        // هنا سيتم دمج API حقيقي مثل STC Pay أو البنك
        // هذا مثال تجريبي للتوضيح فقط

        try {
            // محاكاة اتصال API
            // $client = new \GuzzleHttp\Client();
            // $response = $client->post('https://api.paymentprovider.com/payout', [
            //     'json' => [
            //         'amount' => $payout->net_amount,
            //         'currency' => 'SAR',
            //         'recipient' => Auth::user()->phone, // أو رقم الحساب البنكي
            //         'method' => $payout->payment_method,
            //     ]
            // ]);

            // محاكاة نجاح API
            return [
                'success' => true,
                'reference_id' => 'REF' . time() . rand(1000, 9999),
            ];

            // في حالة فشل API حقيقي:
            // return [
            //     'success' => false,
            //     'message' => 'فشل في عملية التحويل، يرجى التحقق من المعلومات والمحاولة لاحقاً'
            // ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'فشل في الاتصال بمزود الدفع: ' . $e->getMessage()
            ];
        }
    }

    public function table(Table $table): Table
    {
        $childrenIds = Auth::user()->children->pluck('id')->toArray();
        return $table
            ->query(
                // Replace with your actual model query
                Transaction::query()
                    ->with(['user', 'reciever'])
                    ->when(
                        $this->activeTab == 'completed',
                        fn($q) => $q->where('status', Transaction::STATUS_COMPLETED)
                    )
                    ->when(
                        $this->activeTab == 'in_progress',
                        fn($q) => $q->where('status', Transaction::STATUS_IN_PROGRESS)
                    )
                    ->when(
                        $this->activeTab == 'pending',
                        fn($q) => $q->where('status', Transaction::STATUS_PENDING)
                    )
                    ->whereIn('from_user_id', $childrenIds)
                    ->orWhereIn('to_user_id', $childrenIds)
                    ->orderBy('created_at', 'desc')
            )
            ->columns([
                TextColumn::make('number')
                    ->alignment(Alignment::Center)
                    ->label(__('ms_lang.transaction_number'))
                    ->size('base')
                    ->formatStateUsing(fn($state) => "#$state")
                    ->weight('medium'),
                TextColumn::make('child_name')
                    ->label(__('ms_lang.child'))
                    ->state(function ($record) use ($childrenIds) {
                        if (in_array($record->from_user_id, $childrenIds)) {
                            return $record->user->name;
                        } else if (in_array($record->to_user_id, $childrenIds)) {
                            return $record->reciever->name;
                        };
                    }),
                TextColumn::make('created_at')
                    ->alignment(Alignment::Center)
                    ->label(__('ms_lang.date_time'))
                    ->formatStateUsing(fn($state) => parseDate($state)?->translatedFormat('d M, Y'))
                    ->size('base')
                    ->weight('medium'),
                TextColumn::make('type')
                    ->alignment(Alignment::Center)
                    ->label(__('ms_lang.transaction_type'))
                    ->formatStateUsing(fn($state) => match ($state) {
                        Transaction::TYPE_WALLET_TOPUP => __('ms_lang.transaction_type_wallet_topup'),
                        Transaction::TYPE_SUBSCRIPTION => __('ms_lang.transaction_type_subscription'),
                        Transaction::TYPE_REFUND => __('ms_lang.transaction_type_refund'),
                        Transaction::TYPE_TEACHER_PAYMENT => __('ms_lang.transaction_type_teacher_payment'),
                        Transaction::TYPE_PAYOUT => __('ms_lang.payout'),
                        Transaction::TYPE_REFERRAL_EARN => __('ms_lang.referral_earn'),
                    })
                    ->size('base')
                    ->weight('medium'),
                TextColumn::make('amount')
                    ->alignment(Alignment::Center)
                    ->label(__('ms_lang.amount'))
                    ->formatStateUsing(
                        fn($state, $record) =>
                        $record->from_user_id == Auth::id()
                            ? "- $state " . __('ms_lang.riyal')
                            : "+ $state " . __('ms_lang.riyal')
                    )
                    ->size('base')
                    ->weight('medium'),
                TextColumn::make('status')
                    ->label(__('ms_lang.status'))
                    ->alignment(Alignment::Center)
                    ->badge()
                    ->formatStateUsing(fn($state) => match ($state) {
                        Transaction::STATUS_PENDING => __('ms_lang.transaction_status_pending'),
                        Transaction::STATUS_IN_PROGRESS => __('ms_lang.in_progress'),
                        Transaction::STATUS_COMPLETED => __('ms_lang.transaction_status_completed'),
                        Transaction::STATUS_FAILED => __('ms_lang.transaction_status_failed'),
                    })
                    ->color(fn($state) => match ($state) {
                        Transaction::STATUS_PENDING => 'warning',
                        Transaction::STATUS_COMPLETED => 'success',
                        Transaction::STATUS_IN_PROGRESS => 'primary',
                        Transaction::STATUS_FAILED => 'danger',
                    })
                    ->size('base')
                    ->weight('medium'),
                TextColumn::make('payment_method')
                    ->alignment(Alignment::Center)
                    ->label(__('ms_lang.payment_method'))
                    ->default('--')
                    ->size('base')
                    ->weight('medium'),
                TextColumn::make('fees')
                    ->state(fn($record) => 0.02 * $record->amount)
                    ->label(__('ms_lang.transaction_fees'))
                    ->visible(fn() => $this->activeTab == 'payout')
                    ->size('base')
                    ->alignment(Alignment::Center)
                    ->weight('medium'),
                TextColumn::make('final_balance')
                    ->state(fn($record) => $record->amount - 0.02 * $record->amount)
                    ->visible(fn() => $this->activeTab == 'payout')
                    ->label(__('ms_lang.final_amount'))
                    ->size('base')
                    ->alignment(Alignment::Center)
                    ->weight('medium'),
            ])
            ->filters([
                // Add your filters here
            ])
            ->actions([
                Tables\Actions\Action::make('view_details')
                    ->button()
                    ->hiddenLabel()
                    ->icon('heroicon-o-eye')
                    ->visible(fn($record) => $this->activeTab == 'payout' && $record->number)
                    ->color('primary')
                    ->size('xl')
                    ->extraAttributes([
                        'style' => 'padding: 0.5rem;'
                    ])
                    ->outlined()
                    ->url(fn($record) => TransactionDetails::getUrl(['transaction' => $record->number]))
            ])
            ->emptyState(view('modules.teacher.filament.pages.empty-component'))
            ->defaultSort('created_at', 'desc');
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function exportPdf(): void
    {
        // Handle PDF export logic
    }

    protected function getViewData(): array
    {
        return [
            'totalMinutes' => $this->totalMinutes,
            'totalBalance' => $this->totalBalance,
            'paidBalance' => $this->paidBalance,
            'pendingBalance' => $this->pendingBalance,
            'bonusExpiry' => $this->bonusExpiry,
            'walletEmpty' => $this->walletEmpty,
            'transactions' => $this->transactions,
            'canWithdraw' => $this->paidBalance >= 100,
        ];
    }
}
