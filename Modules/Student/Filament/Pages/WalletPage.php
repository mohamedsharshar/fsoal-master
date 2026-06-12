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
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\View\View;

class WalletPage extends Page implements HasForms, HasActions, HasTable
{
    use InteractsWithTable, InteractsWithForms, InteractsWithFormActions, InteractsWithActions;
    // protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'modules.student.filament.pages.wallet';

    protected static ?string $navigationLabel = 'Wallet';
    protected static ?string $slug = 'my-wallet';

    protected static ?int $navigationSort = 7;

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
    public $filterDate;
    public $searchTerm = '';
    public $transactionType;


    public function mount()
    {
        $this->to_date = today()->format('Y-m-d');
        $this->loadWalletData();
        $this->filterDate = '';
      //  $this->transactionType = '';
    }

    #[On('walletUpdated')]
    public function loadWalletData()
    {
        $wallet = UserBalance::where('user_id', Auth::id())->first();
        // $transactions = Transaction::where('to_user_id', Auth::id())->whereDate('created_at', '<=', $this->to_date);

        if ($wallet) {
            $this->totalMinutes = $wallet->balance_minutes + $wallet->bonuses;
            $this->totalBalance = $wallet->balance_money + $wallet->bonuses;
            $this->bonus = $wallet->bonuses;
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

    public function openPayoutAction(): Action
    {
        return Action::make('openPayout')
            ->label(__('ms_lang.request_payout'))
            ->modalHeading(__('ms_lang.request_payout'))
            ->modalSubmitActionLabel(__('ms_lang.confirm_payout'))
            ->form([
                TextInput::make('payoutAmount')
                    ->label(__('ms_lang.payout_amount'))
                    ->numeric()
                    ->minValue(100)
                    ->maxValue($this->paidBalance),
                Select::make('paymentMethod')
                    ->label(__('ms_lang.payment_method'))
                    ->options([
                        'stc_pay' => 'STC Pay',
                        'bank' => __('ms_lang.bank_transfer'),
                    ]),
            ])
            ->action(fn($data) => $this->processPayout($data));
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.wallet');
    }

    public static function getNavigationGroup(): string
    {
        return __('ms_lang.other');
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
                        50 => '50 ' . __('ms_lang.sar'),
                        100 => '100 ' . __('ms_lang.sar'),
                        250 => '250 ' . __('ms_lang.sar'),
                        500 => '500 ' . __('ms_lang.sar'),
                        700 => '700 ' . __('ms_lang.sar'),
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
                    ->label(__('ms_lang.custom_amount'))
                    ->live()
                    ->numeric()
                    ->minValue(50)
                    ->maxValue(5000)
                    ->visible(fn (Get $get) => $get('amount') === 'custom')
                    ->helperText(fn (Get $get) => $get('custom_amount') >= 500 ?
                        __('ms_lang.amount_bonus', ['amount' => $get('custom_amount') * 0.1]) :
                        __('ms_lang.bigger_500')),
            ]);
    }

    public function getFormActions(): array
    {
        return [
            // Action::make("save")
            //     ->label(__('ms_lang.save')),
            Action::make("topUp")
                ->label(__('ms_lang.top_up_wallet'))
                ->color('primary')
                ->action(function (array $data) {
                    // التحقق من صحة البيانات
                    if ($data['amount'] === 'custom' && empty($data['custom_amount'])) {
                        Notification::make()
                            ->title(__('ms_lang.error'))
                            ->body(__('ms_lang.please_enter_custom_amount'))
                            ->danger()
                            ->send();
                        return;
                    }

                    $amount = $data['amount'] === 'custom' ? $data['custom_amount'] : $data['amount'];
                    $bonus = $amount >= 500 ? $amount * 0.1 : 0;
                    $bonus_expiry = now()->addMonths(3)->format('Y-m-d');

                    // الحصول على المحفظة أو إنشاؤها
                    $wallet = Auth::user()->balance()->firstOrCreate();

                    try {
                        $transaction = Transaction::create([
                            'from_user_id' => Auth::id(),
                            'amount' => $amount,
                            'to_user_id' => Auth::id(),
                            'type' => Transaction::TYPE_WALLET_TOPUP,
                            'old_balance' => $wallet->balance_money,
                            'status' => Transaction::STATUS_COMPLETED,
                            'new_balance' => $wallet->balance_money + $amount,
                            'description' => 'Wallet top up'
                        ]);

                        $wallet->update([
                            'balance_money' => $wallet->balance_money + $amount,
                            'bonuses' => $wallet->bonuses + $bonus,
                            'bonuses_expiry' => $bonus_expiry,
                        ]);

                        Mail::to(Auth::user()->email)->send(new TopUpWalletMail(
                            Auth::user(),
                            $amount,
                            $bonus,
                            $wallet->balance_money + $wallet->bonuses,
                            [$amount, $bonus]
                        ));

                        Notification::make()
                            ->title(__('ms_lang.wallet_topped_up_successfully'))
                            ->body(__('ms_lang.new_balance') . ': ' . ($wallet->balance_money + $wallet->bonuses) . ' ' . __('ms_lang.sar'))
                            ->success()
                            ->send();

                        $this->loadWalletData();

                        $this->dispatch('close-modal', id: 'filament-panels-modal');

                    } catch (\Exception $e) {
                        Notification::make()
                            ->title(__('ms_lang.error'))
                            ->body(__('ms_lang.failed_to_top_up_wallet') . ': ' . $e->getMessage())
                            ->danger()
                            ->send();
                    }
                })
                ->extraAttributes(['class' => 'w-full']),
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
        //dd($this->transactionType);
        return $table
            ->query(
                Transaction::query()
                    ->with(['user', 'reciever'])
                    ->where(function($q) {
                        $q->where('from_user_id', Auth::id())
                          ->orWhere('to_user_id', Auth::id());
                    })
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
                    ->orderBy('created_at', 'desc')
            )
            ->columns([
                TextColumn::make('number')
                    ->alignment(Alignment::Center)
                    ->label(__('ms_lang.transaction_number'))
                    ->size('base')
                    ->formatStateUsing(fn($state) => "#$state")
                    ->weight('medium'),
                TextColumn::make('created_at')
                    ->alignment(Alignment::Center)
                    ->label(__('ms_lang.date_time'))
                    ->formatStateUsing(fn($state) => parseDate($state)?->translatedFormat('d M, Y'))
                    ->size('base')
                    ->weight('medium'),
                TextColumn::make('type')
                    ->alignment(Alignment::Center)
                    ->label(__('ms_lang.transaction_type'))
                    ->formatStateUsing(fn($state) => Transaction::types()[$state] ?? __('ms_lang.Unknown'))
                    ->size('base')
                    ->weight('medium'),
                TextColumn::make('description')
                    ->alignment(Alignment::Center)
                    ->label(__('ms_lang.Description'))
                    ->wrap()
                    ->size('base')
                    ->weight('medium')
                    ->default('--'),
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
                        default => __('ms_lang.Unknown')
                    })
                    ->color(fn($state) => match ($state) {
                        Transaction::STATUS_PENDING => 'warning',
                        Transaction::STATUS_COMPLETED => 'success',
                        Transaction::STATUS_IN_PROGRESS => 'primary',
                        Transaction::STATUS_FAILED => 'danger',
                        default => 'gray'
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
                Filter::make('transactionType')
                    ->label(__('ms_lang.transaction_type'))
                    ->form([
                        Select::make('type')
                            ->label(__('ms_lang.transaction_type'))
                            ->options(Transaction::types())
                            ->placeholder(__('ms_lang.all'))
                            ->searchable()
                            
                            ->preload()
                    ])
                    ->columnSpan(1)
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['type'],
                            fn(Builder $query, $value): Builder => $query->where('type', $value)
                        );
                    }),
                Filter::make('filterDate')
                    ->label(__('ms_lang.date'))
                    ->form([
                        DatePicker::make('date')
                           ->extraAlpineAttributes(['style' => 'padding: 6px !important;'])
                            ->label(__('ms_lang.date'))
                    ])
                    ->columnSpan(1)
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['date'],
                            fn(Builder $query, $date): Builder => $query->whereDate('created_at', $date)
                        );
                    }),
            ], layout: \Filament\Tables\Enums\FiltersLayout::AboveContent)
            ->filtersFormColumns(2)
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
