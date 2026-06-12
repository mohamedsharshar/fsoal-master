<?php

namespace Modules\Student\Filament\Pages;

use App\Models\BonusCredit;
use App\Models\Transaction;
use App\Models\CreditCard;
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
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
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
use Filament\Support\RawJs;

class ChargeWalletPage extends Page implements HasForms, HasActions
{
    use InteractsWithForms, InteractsWithFormActions, InteractsWithActions;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'modules.student.filament.pages.charge-wallet';

    protected static ?string $navigationLabel = 'Wallet';
    protected static ?string $slug = 'my-wallet/charge-wallet';

    protected static ?int $navigationSort = 1;

    public $step = 0;

    public $activeTab = 'all';
    public $startDate;
    public $endDate;
    public $searchTerm = '';
    public $transactionType;

    public static bool $shouldRegisterNavigation = false;

    public ?array $data = [];
    public ?array $accountData = [];

    public function getForms(): array
    {
        return [
            'amountForm',
            'addAccountForm',
            'paymentForm',
        ];
    }


    public function amountForm(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('amount')
                    ->label(__('ms_lang.enter_charge_amount'))
                    ->extraFieldWrapperAttributes([
                        'class' => 'custom-payout-attributes',
                    ])
                    ->numeric()
                    ->placeholder('0000')
                    ->suffix(new HtmlString('<img src="' . asset('uploads/Saudi_Riyal_Symbol-1.png') . '" style="width:21.3px; height:24px;" alt="currency">'))
                    ->required()
                    ->minValue(100)
                    ->extraInputAttributes([
                        'class' => 'text-right text-2xl font-semibold',
                        'dir' => 'rtl'
                    ])
                    // ->live()
                    ->columnSpanFull(),

                ToggleButtons::make('amount')
                    ->label(__('ms_lang.payout_amount'))
                    ->options([
                        100 => '100 رس',
                        200 => '200 رس',
                        300 => '300 رس',
                        400 => '400 رس',
                        500 => '500 رس',
                    ])
                    // ->live()
                    ->inline(),
            ])
            ->statePath('data');
    }

    public function submitAmountForm()
    {
        // $this->validate([
        //     'data.amount' => 'bail|required|min:100',
        // ]);
         return redirect()->route('recharge_wallet', ['amount' => $this->data['amount']]);
        //$this->step++;
    }

    public function paymentForm(Form $form): Form
    {
        if ($this->step == 'stc_pay') {
            return $form
                ->schema([
                    TextInput::make('phone_number')
                        ->label(__('ms_lang.phone_number'))
                        ->extraFieldWrapperAttributes([
                            'class' => 'custom-payout-attributes',
                        ])
                        ->columnSpanFull(),
                    // Checkbox::make('save_data')
                    //     ->label(__('ms_lang.save_account_data'))
                ])
                ->statePath('data');
        } else {
            return $form
                ->schema([
                    TextInput::make('card_holder_name')
                        ->label(__('ms_lang.card_holder_name'))
                        ->required()
                        ->extraFieldWrapperAttributes([
                            'class' => 'custom-payout-attributes',
                        ]),
                    TextInput::make('card_number')
                        ->label(__('ms_lang.card_number'))
                        ->required()
                        ->placeholder('1234 1234 1234 1234')
                        ->rules(['digits:16'])
                        ->mask('9999999999999999')
                        // ->dehydrateStateUsing(fn($state) => str_replace(' ', '', $state))
                        ->extraFieldWrapperAttributes([
                            'class' => 'custom-payout-attributes',
                            'direction' => 'ltr'
                        ]),
                    Grid::make(2)
                        ->schema([
                            TextInput::make('ccv')
                                ->label('CCV')
                                ->length(4)
                                ->numeric()
                                ->required()
                                ->rules(['digits_between:3,4'])
                                ->minValue(1000)
                                ->mask('9999')
                                ->extraFieldWrapperAttributes([
                                    'class' => 'custom-payout-attributes',
                                ]),
                            TextInput::make('end_date')
                                ->label(__('ms_lang.end_date'))
                                ->mask('99/99')
                                ->placeholder('MM/YY')
                                ->required()
                                // ->rules(['regex:/^(0[1-9]|1[0-2])\/\d{2}$/'])
                                ->validationMessages([
                                    'regex' => 'The expiry date must be in the format MM/YY (e.g., 08/27).',
                                ])
                                ->extraFieldWrapperAttributes([
                                    'class' => 'custom-payout-attributes',
                                ]),
                        ]),
                    Checkbox::make('save_card_data')
                        ->default(0)
                        ->label(__('ms_lang.save_card_data'))
                        ->extraFieldWrapperAttributes([
                            'class' => 'custom-payout-attributes',
                        ])
                ])
                ->statePath('data');
        }
    }

    public function submitPaymentForm()
    {
        $this->paymentForm->validate();

        // try {
        DB::beginTransaction();

        $wallet = UserBalance::where('user_id', Auth::id())->first();

        $transaction = Transaction::create([
            'to_user_id' => Auth::id(),
            'status' => Transaction::STATUS_PENDING,
            'type' => Transaction::TYPE_WALLET_TOPUP,
            // 'bank_account_id' => $this->data['selectedBank'],
            'amount' => $this->data['amount'],
            'old_balance' => $wallet->balance_money,
        ]);

        DB::commit();

        DB::beginTransaction();

        $wallet->balance_money += $this->data['amount'];

        if ($this->data['amount'] >= 500) {
            $wallet->bonuses += $this->data['amount'] * 0.1;
            $wallet->bonuses_expiry = now()->addMonth();
        }

        $wallet->save();

        $transaction->update([
            'new_balance' => $wallet->balance_money,
            'status' => Transaction::STATUS_COMPLETED,
        ]);

        DB::commit();
        $this->dispatchSuccessModal();
        // } catch (\Throwable $th) {
        //     DB::rollBack();
        // }


        // dd($this->data);
        if ($this->step == 'choose_card') {

            // if($this->data['save_card_data'] ?? false)
            // {
            //     $encryptedCardNumber = Hash::make(str_replace(' ', '', $this->data['card_number']));
            //     $date = explode('/', $this->data['end_date']);
            //     $hashedDate = array_map( function($v) {
            //         $first = Hash::make($v);
            //         return Hash::make($first);
            //     }, $date);
            //     CreditCard::create([
            //         'card_holder_name' => $this->data['card_holder_name'],
            //         'card_number_encrypted' => $encryptedCardNumber,
            //         'expiry_month' => $hashedDate[0],
            //         'expiry_year' => $hashedDate[1],
            //     ]);
            // }

        }
    }

    public function dispatchSuccessModal()
    {
        $this->dispatch('transaction_success_dynamic', [
            'title' => __('ms_lang.transaction_done_successfully'),
            'text' => __('ms_lang.wallet_charged_successfully')
                . ' '
                . __('ms_lang.your_balance')
                . ' '
                . Auth::user()->balance->balance_money + Auth::user()->balance->bonuses
                . ' '
                . __('ms_lang.riyal')
                . ' (' . Auth::user()->balance->balance_money
                . ' '
                . __('ms_lang.paid_balance')
                . ' + '
                .  Auth::user()->balance->bonuses
                . ' '
                . __('ms_lang.bonus') . ')',
            'image' => asset('uploads/images/receipt.gif'),
            'confirmButtonText' => __('ms_lang.back_to_wallet'),
            'denyButtonText' => __('ms_lang.home_page'),
            'confirmUrl' => WalletPage::getUrl(),
            'denyUrl' => '/parent',
        ]);
    }

    public function submitPaymentMethod()
    {
        $this->validate([
            'data.payment_method' => 'bail|required',
        ]);

        if ($this->data['payment_method'] == 'card') {
            if (Auth::user()->credit_cards->count()) {
                $this->step = 'choose_card';
            } else {
                $this->step = 'card';
            }
        } elseif ($this->data['payment_method'] == 'stc_pay') {
            $this->step = 'stc_pay';
        }
    }

    public function addAccountForm(Form $form)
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

    public function getTitle(): string
    {
        return '';
    }
}
