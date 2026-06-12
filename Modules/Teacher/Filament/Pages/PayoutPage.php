<?php

namespace Modules\Teacher\Filament\Pages;

use App\Models\BankAccount;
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
use Filament\Forms;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\HtmlString;
use Livewire\Attributes\On;
use Modules\Auth\Emails\TopUpWalletMail;
use Modules\Auth\Emails\PayoutRequestMail;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class PayoutPage extends Page implements HasForms, HasActions
{
    use InteractsWithForms, InteractsWithFormActions, InteractsWithActions;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'modules.teacher.filament.pages.payout';

    // protected static ?string $navigationLabel = 'Wallet';

    // protected static ?int $navigationSort = 1;

    public static bool $shouldRegisterNavigation = false;
    public static ?string $slug = 'my-wallet/payout';
    public int $step = 0;

    public ?array $data = [];
    public ?array $accountData = [];

    public function getForms(): array
    {
        return [
            'amountForm',
            'addAccountForm',
        ];
    }

    public function mount()
    {
        if(Auth::user()->balance->balance_money < 100){
            return $this->redirect(WalletPage::getUrl());
        }
    }

    public function amountForm(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('amount')
                    ->label(__('ms_lang.enter_payout_amount'))
                    ->extraFieldWrapperAttributes([
                        'class' => 'custom-payout-attributes',
                    ])
                    ->numeric()
                    ->placeholder('0000')
                    ->suffix(new HtmlString('<img src="' . asset('uploads/Saudi_Riyal_Symbol-1.png') . '" style="width:21.3px; height:24px;" alt="currency">'))
                    ->required()
                    ->lte(Auth::user()->balance()->firstOrCreate()->balance_money)
                    ->validationMessages([
                        'lte' => __('ms_lang.dont_have_enough_balance')
                    ])
                    ->extraInputAttributes([
                        'class' => 'text-right text-2xl font-semibold',
                        'dir' => 'rtl'
                    ])
                    // ->live()
                    ->columnSpanFull(),

                ToggleButtons::make('amount')
                    ->label(__('ms_lang.payout_amount'))
                    ->options([
                        50 => '50 رس',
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
        $this->validate([
            'data.amount' => 'bail|required|max:' . Auth::user()->balance->balance_money,
        ], [
            'data.amount.max' => __('ms_lang.dont_have_enough_balance')
        ]);

        $this->step++;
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

    public function saveAccount()
    {
        $data = $this->accountData;

        $data['user_id'] = Auth::id();

        BankAccount::create($data);

        Notification::make()
            ->title(__('ms_lang.account_created_successfully'))
            ->success()
            ->send();

        return;
    }

    public function confirmPayout()
    {

        $userBalance = Auth::user()->balance->balance_money;
        $amount = $this->data['amount'];

        try {
            DB::beginTransaction();

            Transaction::create([
                'from_user_id' => Auth::id(),
                'status' => Transaction::STATUS_IN_PROGRESS,
                'type' => Transaction::TYPE_PAYOUT,
                'bank_account_id' => $this->data['selectedBank'],
                'amount' => $amount,
                'old_balance' => $userBalance,
                'new_balance' => $userBalance - $amount,
            ]);

            Payout::create([
                'user_id' => Auth::id(),
                'amount' => $amount,
                // 'payment_method' => $data['payment_method'],
                'service_fee' => $amount * 0.02,
                'net_amount' => $amount - $amount * 0.02,
                'status' => Payout::STATUS_PENDING,
            ]);

            UserBalance::where('user_id', Auth::id())->update([
                'balance_money' => $userBalance - $amount,
                'pending_payout_balance' => $amount,
            ]);

            DB::commit();

            $this->dispatch('transaction_success');
        } catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
        }
    }

    public function getTitle(): string
    {
        return '';
    }
}
