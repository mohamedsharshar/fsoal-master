<?php

namespace Modules\Adminpanel\Filament\Resources;

use Modules\Adminpanel\Filament\Resources\TicketResource\Pages;
use Modules\Adminpanel\Filament\Resources\TicketResource\RelationManagers;
use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserBalance;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Enums\FiltersLayout as FiltersLayoutEnum;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Auth;

class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('subject.en')->label('الموضوع (EN)')
                    ->required(),
                TextInput::make('subject.ar')->label('الموضوع (AR)')
                    ->required(),

                Textarea::make('message.en')->label('الرسالة (EN)')
                    ->required(),
                Textarea::make('message.ar')->label('الرسالة (AR)')
                    ->required(),

                Textarea::make('reply.en')->label('الرد (EN)')
                    ->required(),
                Textarea::make('reply.ar')->label('الرد (AR)')
                    ->required(),

                Select::make('priority')
                    ->options(['low' => 'منخفض', 'medium' => 'متوسط', 'high' => 'عالي'])
                    ->required(),

                Select::make('status')
                    ->options(['open' => 'مفتوحة', 'pending' => 'قيد الانتظار', 'resolved' => 'محلولة', 'closed' => 'مغلقة'])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('serial')
                    ->label('#')
                    ->state(function ($record, $livewire, $rowLoop) {
                        return $rowLoop->iteration;
                    }),

                TextColumn::make('subject')
                    ->label(__('ms_lang.ticket_subject'))
                    ->sortable()
                    ->searchable()
                    ->limit(20)
                    ->formatStateUsing(fn($state) => is_array($state) ? $state['ar'] ?? $state['en'] : $state),
                TextColumn::make('message')
                    ->label(__('ms_lang.ticket_message'))
                    ->sortable()
                    ->searchable()
                    ->limit(25),
                TextColumn::make('reply')
                    ->label(__('ms_lang.ticket_reply'))
                    ->sortable()
                    ->searchable()
                    ->limit(20)
                    ->formatStateUsing(fn($state) => is_array($state) ? $state['ar'] ?? $state['en'] : $state),
                TextColumn::make('status')
                    ->label(__('ms_lang.status'))
                    ->sortable()
                    ->searchable()
                    ->badge(),
                TextColumn::make('priority')
                    ->label(__('ms_lang.priority'))
                    ->sortable()
                    ->searchable()
                    ->badge(),
                TextColumn::make('created_at')
                    ->label(__('ms_lang.created_at+'))
                    ->date(),
            ])
            ->defaultSort('created_at', 'desc')


            /////////////////////////////////////////////////////////////////////////
            ->filters([
                Filter::make('search')
                    ->form([
                        \Filament\Forms\Components\TextInput::make('search')
                            ->label(__('ms_lang.status') . '/'
                                . __('ms_lang.priority')),
                    ])
                    ->query(function (Builder $query, array $data) {
                        if ($search = $data['search'] ?? null) {
                            $query->where(function ($q) use ($search) {

                                $q->where('status', 'like', "%$search%")
                                    ->orWhere('priority', 'like', "%$search%");
                            });
                        }
                    })
                    ->columnSpan(3), // Take up more space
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

            ], layout: FiltersLayoutEnum::AboveContent)
            ->filtersFormColumns(6) // Adjust the number of columns in the filter form
            ->filtersFormWidth('full') // Make the filter form take full width



            ////////////////////////////////////////////////////////////////



            ->actions([
                Tables\Actions\EditAction::make(),
                ////////////////////////////////////////////////////////////

                Tables\Actions\Action::make('addBonusCredit')
                    ->label('إصدار رصيد تعويضي')
                    ->icon('heroicon-o-currency-dollar')
                    ->color('success')
                    ->modalHeading('إصدار رصيد تعويضي')
                    ->form(function (Ticket $record) {
                        $initialUserId = $record->user_id;
                        $initialBalance = UserBalance::where('user_id', $initialUserId)->value('balance_minutes') ?? 0;

                        return [
                            Select::make('to_user_id')
                                ->label('المستخدم')
                                ->searchable()
                                ->options(fn() => User::pluck('name', 'id'))
                                ->default($initialUserId)
                                ->required()
                                ->reactive()
                                ->afterStateUpdated(function ($state, callable $set) {
                                    $balance = UserBalance::where('user_id', $state)->value('balance_minutes') ?? 0;
                                    $set('current_balance', $balance);
                                }),

                            TextInput::make('current_balance')
                                ->label('الرصيد الحالي (دقائق)')
                                ->default($initialBalance)
                                ->disabled()
                                ->dehydrated(false), // don't send this to the action

                            TextInput::make('balance_minutes')
                                ->label('اضافة رصيد دقائق')
                                ->numeric()
                                ->required(),
                        ];
                    })
                    ->action(function (array $data) {
                        $userBalance = UserBalance::firstOrCreate(['user_id' => $data['to_user_id']]);

                        $user = User::find($data['to_user_id']);

                        Transaction::create([
                            'from_user_id' => Auth::id(),
                            'to_user_id' => $data['to_user_id'],
                            'type' => 2, // e.g. 2 = تعبئة المحفظة (wallet top-up)
                            'amount' => $data['balance_minutes'],
                            'status' => 1, // 1 = مكتملة (completed)
                            'payment_method' => 'manual', // or 'admin'
                            'description' =>  'رصيد مضاف يدويًا من قبل الإدارة',
                            'created_at' => now(),
                            'updated_at' => now(),
                            'old_balance' => $userBalance->value('balance_minutes'),
                            'new_balance' => $userBalance->value('balance_minutes') + $data['balance_minutes'],
                        ]);

                        $userBalance->increment('balance_minutes', $data['balance_minutes']);
                        $userBalance->save();

                    })

            ])


            ///////////////////////////////////////////////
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
            'index' => Pages\ListTickets::route('/'),
            'create' => Pages\CreateTicket::route('/create'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),
        ];
    }









    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.tickets_management');
    }

    public static function getLabel(): string
    {
        return __('ms_lang.ticket');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.tickets');
    }

    public static function getPluralLabel(): ?string
    {
        return __('ms_lang.tickets');
    }
}
