<?php

namespace Modules\Payment\Filament\Resources;

use App\Filament\Exports\TransactionExporter;
use App\Models\SubscriptionPlan;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserBalance;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\MultiSelectFilter;
use Filament\Tables\Filters\SelectFilter;
use Modules\Payment\Filament\Resources\WalletAdjustmentResource\Pages;
use App\Models\UserPlan;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Enums\FiltersLayout as FiltersLayoutEnum;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;

use function Filament\Support\format_number;

class WalletAdjustmentResource extends Resource
{
    protected static ?string $model = UserBalance::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 3;

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.Financial Management');
    }
    public static function getLabel(): string
    {
        return __('ms_lang.wallets_balances');
    }
    public static function getPluralLabel(): string
    {
        return __('ms_lang.wallets_balances');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.wallets_balances');
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('to_user_id')
                    ->label(__("ms_lang.user"))
                    ->searchable()
                    ->options([
                        User::where('role_id', User::PARENT, User::STUDENT)->pluck('name', 'id')->toArray()
                    ])
                    ->required()
                    ->live()
                    ->columnSpanFull()
                    ->preload(),

                Placeholder::make('user_balances')
                    ->label('')
                    ->visible(fn($get) => $get('to_user_id'))
                    ->columnSpanFull()
                    ->content(function (callable $get) {
                        $userId = $get('to_user_id');

                        $user = UserBalance::firstOrCreate([
                            'user_id' => $userId,
                        ]);

                        return new HtmlString("
                            <div class='grid grid-cols-2 gap-4'>
                                <div><strong>" . __('ms_lang.paid_blanace') . ":</strong> {$user->balance_money}</div>
                                <div><strong>" . __('ms_lang.bonus_balance') . ":</strong> {$user->bonuses}</div>
                                <div><strong>" . __('ms_lang.total_balance') . ":</strong> " . $user->balance + $user->bonuses . "</div>
                                <div><strong>" . __('ms_lang.balance_minutes') . ":</strong> {$user->balance_minutes}</div>
                            </div>
                        ");
                    })
                    ->columnSpanFull(),

                Select::make('type')
                    ->label(__('ms_lang.adjust_type'))
                    ->options([
                        Transaction::TYPE_WALLET_TOPUP => __('ms_lang.top-up_wallet'),
                        Transaction::TYPE_ADD_BONUS => __('ms_lang.bonus_balance'),
                    ])
                    ->live()
                    ->required(),

                TextInput::make('amount')
                    ->label(__("ms_lang.amount"))
                    ->numeric()
                    ->required(),

                DatePicker::make('expiry_date')
                    ->label(__("ms_lang.expiry_date"))
                    ->visible(fn($get) => $get('type') == Transaction::TYPE_ADD_BONUS)
                    ->default(now()->addMonths(3)->format('Y-m-d'))
                    ->required(),

                Textarea::make('note')
                    ->columnSpanFull()
                    ->label(__('ms_lang.adjust_reason'))
                    ->required(),

                TextInput::make('currency')
                    ->label(__("ms_lang.currency"))
                    ->default(__('ms_lang.sar'))
                    ->readOnly(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(Transaction::query()->where('from_user_id', Auth::id()))
            ->columns([

                TextColumn::make('id')->label('#')->sortable()->searchable(),
                TextColumn::make('reciever.name')->label(__('ms_lang.name'))->searchable(),
                TextColumn::make('reciever.type')->label(__('ms_lang.role'))->searchable(),
                TextColumn::make('type')->label(__('ms_lang.Type'))
                    ->badge()
                    ->formatStateUsing(fn($state) => Transaction::types()[$state] ?? '-'),
                TextColumn::make('payment_method')->label(__('ms_lang.payment_method')),
                // TextColumn::make('user.email')->label(__('ms_lang.email'))->searchable(),
                BadgeColumn::make('status')->label(__('ms_lang.Status'))
                    ->formatStateUsing(fn($state) => Transaction::statuses()[$state] ?? '-'),
                TextColumn::make('lesson.name')->label(__('ms_lang.Class')),
                TextColumn::make('amount')->label(__('ms_lang.Price')),
                TextColumn::make('new_balance')->label(__('ms_lang.final_balance'))->sortable(),
                TextColumn::make('created_at')->label(__('ms_lang.created_at'))->dateTime()->sortable(),
            ])
            ->defaultSort('id', 'desc')

            ->headerActions([
                ExportAction::make()
                    ->exporter(TransactionExporter::class)
            ])

            ->filters([
                Filter::make('search')
                    ->form([
                        \Filament\Forms\Components\TextInput::make('search')
                            ->label(__('ms_lang.name') . '/' . __('ms_lang.email') . '/#'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if ($search = $data['search'] ?? null) {
                            $query->where(function ($q) use ($search) {
                                $q->where('id', $search)
                                    ->orWhereHas('user', function ($uq) use ($search) {
                                        $uq->where('name', 'like', "%$search%")
                                            ->orWhere('email', 'like', "%$search%");
                                    });
                            });
                        }
                    })
                    ->columnSpan(1),

                Filter::make('parent')
                    ->form([
                        Select::make('parent')
                            ->label(__('ms_lang.parent'))
                            ->live()
                            ->options(User::where('role_id', 5)->pluck('name', 'id')->toArray()),
                        Select::make('child')
                            ->label(__('ms_lang.child'))
                            ->options(fn(Get $get) => $get('parent') ? User::where('parent_id', $get('parent'))->pluck('name', 'id')->toArray() : []),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if ($data['child'] ?? null) {
                            $query->where('from_user_id', $data['child']);
                        } else if ($data['parent'] ?? null) {
                            $query->where('from_user_id', $data['parent']);
                        }
                    })
                    ->columnSpan(2)
                    ->columns(2),
                Filter::make('created_at')
                    ->form([
                        \Filament\Forms\Components\Grid::make(2) // This creates a 2-column grid
                            ->schema([
                                \Filament\Forms\Components\DatePicker::make('from')->label(__('ms_lang.from')),
                                \Filament\Forms\Components\DatePicker::make('to')->label(__('ms_lang.to')),
                            ]),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if ($data['from'] ?? null) {
                            $query->whereDate('created_at', '>=', $data['from']);
                        }
                        if ($data['to'] ?? null) {
                            $query->whereDate('created_at', '<=', $data['to']);
                        }
                    })
                    ->columnSpan(3), // Take up more space

                MultiSelectFilter::make('type')
                    ->label(__('ms_lang.Type'))
                    ->options(Transaction::types())
                    ->columnSpan(1),

                SelectFilter::make('status')
                    ->label(__('ms_lang.Status'))
                    ->options(Transaction::statuses())
                    ->columnSpan(1),
            ], layout: FiltersLayoutEnum::AboveContent)
            ->filtersFormColumns(6)
            ->filtersFormWidth('full')


            ->actions([
                // Tables\Actions\EditAction::make(),
                // Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),

                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWalletAdjustments::route('/'),
            'create' => Pages\CreateWalletAdjustment::route('/create'),
            // 'edit' => Pages\EditWalletAdjustment::route('/{record}/edit'),
        ];
    }
}
