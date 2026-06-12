<?php

namespace Modules\Payment\Filament\Resources;

use Modules\Payment\Filament\Resources\SubscriptionPlanResource\Pages;
use App\Models\SubscriptionPlan;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Filament\Forms\Form;

class SubscriptionPlanResource extends Resource
{
    protected static ?string $model = SubscriptionPlan::class;
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationLabel = 'Subscription Plans';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->schema([
                        TextInput::make('name.ar')
                            ->label(__('ms_lang.Name (Arabic)'))
                            ->required(),
                        TextInput::make('name.en')
                            ->label(__('ms_lang.Name (English)'))
                            ->required(),
                        TextInput::make('price_per_month')
                            ->label(__('ms_lang.Price Per Month'))
                            ->numeric()
                            ->required(),
                        TextInput::make('hours_included')
                            ->label(__('ms_lang.Hours Included'))
                            ->numeric()
                            ->required(),
                        Textarea::make('features.ar')
                            ->label(__('ms_lang.Features (Arabic)'))
                            ->required(),
                        Textarea::make('features.en')
                            ->label(__('ms_lang.Features (English)'))
                            ->required(),


Forms\Components\Section::make(__('ms_lang.Features'))
    ->schema([
        Forms\Components\RichEditor::make('sitefeatures.ar')
            ->label(__('ms_lang.Features (Arabic)'))
            ->required()
            ->columnSpanFull(),

        Forms\Components\RichEditor::make('sitefeatures.en')
            ->label(__('ms_lang.Features (English)'))
            ->required()
            ->columnSpanFull(),
    ])
    ->columns(2),

                
                
                        TextInput::make('discount_percentage')
                            ->label(__('ms_lang.Discount Percentage'))
                            ->numeric()
                            ->default(0),
                        TextInput::make('discount_amount')
                            ->label(__('ms_lang.Discount Amount'))
                            ->numeric()
                            ->default(0),
                        Toggle::make('status')
                            ->label(__('Active')),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('#')->sortable(),
                TextColumn::make('name')
                    ->label(__('ms_lang.Name'))
                    ->formatStateUsing(fn ($state, $record) => $record->getTranslation('name', app()->getLocale()))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('price_per_month')->label(__('ms_lang.Price Per Month'))->sortable(),
                TextColumn::make('hours_included')->label(__('ms_lang.Hours Included'))->sortable(),
                TextColumn::make('discount_percentage')->label(__('ms_lang.Discount %'))->sortable(),
                TextColumn::make('discount_amount')->label(__('ms_lang.Discount Amount'))->sortable(),
                ToggleColumn::make('status')->label(__('ms_lang.Active')),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListSubscriptionPlans::route('/'),
            //'create' => Pages\CreateSubscriptionPlan::route('/create'),
            //'edit' => Pages\EditSubscriptionPlan::route('/{record}/edit'),
        ];
    }


    // LOCALIZATION =====================================================================
    // LOCALIZATION =====================================================================
    // LOCALIZATION =====================================================================
    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.Financial Management');
    }


    public static function getBreadCrumb(): string
    {
        return __('ms_lang.Subscription Plans');
    }

    public static function getPluralLabel(): ?string
    {
        return __('ms_lang.Subscription Plans');
    }

    public static function getLabel(): string
    {
        return __('ms_lang.Subscription Plans');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.Subscription Plan');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.Subscription Plans');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.Subscription Plans');
    }

    public static function getNavigationBadgeColor(): string | null
    {
        $count = SubscriptionPlan::count();
        return $count > 0 ? 'success' : 'gray';
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
