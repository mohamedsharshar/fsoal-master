<?php

namespace Modules\Payment\Filament\Resources;

use App\Models\SubscriptionPlan;
use Modules\Payment\Filament\Resources\UserPlanResource\Pages;
use Modules\Payment\Filament\Resources\UserPlanResource\RelationManagers;
use App\Models\UserPlan;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Enums\FiltersLayout as FiltersLayoutEnum;

class UserPlanResource extends Resource
{
    protected static ?string $model = UserPlan::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    
        protected static ?int $navigationSort = 3;

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.Financial Management');
    }
    public static function getLabel(): string
    {
        return __('ms_lang.user_plans');
    }
     public static function getPluralLabel(): string
    {
        return __('ms_lang.user_plans');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.user_plans');
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                  Select::make('user_id')
                     ->label(__("ms_lang.email"))
                    ->relationship('user', 'email')
                    ->searchable()
                    ->preload(),

                Select::make('plan_id')
                    ->relationship('subscription', 'name')
                    ->label(__("ms_lang.subscription_plan")),

                //TextInput::make('amount')->numeric(),
                TextInput::make('total_balance')
                ->label(__("ms_lang.total_balance"))
                ->numeric(),
              //  TextInput::make('amount_taken')->numeric(),
                //TextInput::make('number_questions')->numeric(),
                TextInput::make('currency')
                ->label(__("ms_lang.currency"))
                ->default('USD'),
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
            TextColumn::make('user.name')->label(__('ms_lang.name'))
            ->searchable()
            ->sortable(),
            TextColumn::make('user.email')->label(__('ms_lang.email'))
            ->searchable()
            ->sortable(),
            TextColumn::make('subscription.name')->label(__('ms_lang.subscription_plan')),
            // TextColumn::make('amount')->label(__('ms_lang.amount')),
            TextColumn::make('total_balance')->label(__('ms_lang.total_balance')),
            // TextColumn::make('amount_taken'),
            // TextColumn::make('number_questions'),
            //TextColumn::make('currency'),
        ])
        ->defaultSort('id', 'desc')
            
            
      
->filters([
    // 🔍 Search filter for user name/email
    Filter::make('search')
        ->form([
            \Filament\Forms\Components\TextInput::make('search')
                ->label(__('ms_lang.name') . '/' . __('ms_lang.email')),
        ])
        ->query(function (Builder $query, array $data) {
            $search = $data['search'] ?? null;
            $locale = app()->getLocale();
            if ($search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                      
                }) ->orWhereHas('subscription', function ($subQuery) use ($search, $locale) {
                      $subQuery->where("name->{$locale}", 'like', "%{$search}%");
                });
            }
        })
        ->columnSpan(2),



/*********************************************************** */
Filter::make('subscription')
    ->form([
        Select::make('subscription_id')
            ->label(__('ms_lang.subscription'))
            ->options(fn () => SubscriptionPlan::all()->pluck('name', 'id'))
            ->searchable()
            ->placeholder(__('ms_lang.select_plan')),
    ])
    ->query(function (Builder $query, array $data) {
        if ($subscriptionId = $data['subscription_id'] ?? null) {
            $query->whereHas('subscription', function ($q) use ($subscriptionId) {
                $q->where('plan_id', $subscriptionId);
            });
        }
    }),


/*************************************************** */



    // 🗓️ Date range filter for created_at
    Filter::make('created_at')
        ->form([
            \Filament\Forms\Components\Grid::make(2)->schema([
                \Filament\Forms\Components\DatePicker::make('from')->label(__('ms_lang.from')),
                \Filament\Forms\Components\DatePicker::make('to')->label(__('ms_lang.to')),
            ]),
        ])
        ->query(function (Builder $query, array $data) {
            if (!empty($data['from'])) {
                $query->whereDate('created_at', '>=', $data['from']);
            }

            if (!empty($data['to'])) {
                $query->whereDate('created_at', '<=', $data['to']);
            }
        })
        ->columnSpan(3),
], layout: FiltersLayoutEnum::AboveContent)
->filtersFormColumns(6)
->filtersFormWidth('full')


            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListUserPlans::route('/'),
            'create' => Pages\CreateUserPlan::route('/create'),
            'edit' => Pages\EditUserPlan::route('/{record}/edit'),
        ];
    }
}
