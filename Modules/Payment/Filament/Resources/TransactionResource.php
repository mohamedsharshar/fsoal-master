<?php

namespace Modules\Payment\Filament\Resources;

use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\Transaction;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Get;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\MultiSelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Actions\ExportAction;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Filters\DateFilter;
use Filament\Tables\Filters\Layout as FiltersLayout;
use Filament\Tables\Enums\FiltersLayout as FiltersLayoutEnum;
use Modules\Payment\Exports\TransactionExporter;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.Transactions');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.Financial Management');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('#')->sortable()->searchable(),
                TextColumn::make('user.name')->label(__('ms_lang.name'))->searchable(),
                TextColumn::make('user.type')->label(__('ms_lang.role'))->searchable(),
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
            ->headerActions([
                ExportAction::make()
                    ->exporter(TransactionExporter::class)
                    ->color('primary')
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
                        if($data['child'] ?? null){
                            $query->where('from_user_id', $data['child']);
                        } else if($data['parent'] ?? null){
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
            ->filtersFormColumns(6) // Adjust the number of columns in the filter form
            ->filtersFormWidth('full'); // Make the filter form take full width
    }

    public static function getPages(): array
    {
        return [
            'index' => \Modules\Payment\Filament\Resources\TransactionResource\Pages\ListTransactions::route('/'),
        ];
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.Transaction');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.Transactions');
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['id', 'user.name', 'user.email'];
    }
}
