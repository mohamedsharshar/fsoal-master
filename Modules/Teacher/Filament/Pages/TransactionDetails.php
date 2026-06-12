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

class TransactionDetails extends Page implements HasForms, HasActions
{
    use InteractsWithForms, InteractsWithFormActions, InteractsWithActions;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'modules.teacher.filament.pages.transaction-details';

    public static bool $shouldRegisterNavigation = false;
    public int|Transaction $transaction;
    public static ?string $slug = 'my-wallet/payout/{transaction}/details';
    
    public function mount()
    {
        $this->transaction = Transaction::where('number', $this->transaction)->first();
        if(!$this->transaction || $this->transaction->from_user_id !== Auth::id()){
            abort(403);
        };
    }
    public function getTitle(): string
    {
        return '';
    }
}
