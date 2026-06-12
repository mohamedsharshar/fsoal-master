<?php

namespace Modules\Adminpanel\Filament\Resources;

use Modules\Adminpanel\Filament\Resources\CountryCityResource\Pages;
use Modules\Adminpanel\Filament\Resources\CountryCityResource\RelationManagers;
use App\Models\CountryCity;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CountryCityResource extends Resource
{
    protected static ?string $model = CountryCity::class;

    protected static ?string $navigationIcon = 'heroicon-o-map';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label(__('ms_lang.Name (Arabic)'))
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('name_en')
                    ->label(__('ms_lang.Name (English)'))
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('parent_id')
                    ->label(__('ms_lang.country / city'))
                    ->default(0)
                    ->options(CountryCity::where('parent_id', 0)->pluck('name', 'id')),
                Forms\Components\TextInput::make('nationality')
                    ->label(__('ms_lang.nationality'))
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('nationality_en')
                    ->label(__('ms_lang.nationality (english)'))
                    ->required()
                    ->maxLength(255),
                Forms\Components\Toggle::make('is_active')
                    ->label(__('ms_lang.active'))
                    ->default(1)
                    ->onColor('success')
                    ->offColor('danger'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->numeric(),
                Tables\Columns\TextColumn::make('name')
                    ->label(__('ms_lang.Name (Arabic)'))
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->label(__('ms_lang.Name (English)'))
                    ->searchable(),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label(__('ms_lang.active'))
                    ->onColor('success')
                    ->offColor('danger'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('ms_lang.created_at'))
                    ->toggleable()
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading(__('ms_lang.empty'));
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
            'index' => Pages\ListCountryCities::route('/'),
            'create' => Pages\CreateCountryCity::route('/create'),
            'view' => Pages\ViewCountryCity::route('/{record}'),
            'edit' => Pages\EditCountryCity::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    //=============== LOCALIZATION ==========================

    public static function getBreadCrumb(): string
    {
        return __('ms_lang.countries_cities');
    }

    public static function getPluralLabel(): ?string
    {
        return __('ms_lang.countries_cities');
    }

    public static function getLabel(): string
    {
        return __('ms_lang.countries_cities');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.countries_cities');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.countries_cities');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.countries_cities');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.Platform Settings');
    }

    // public static function getNavigationBadge(): ?string
    // {
    //     return CountryCity::all()->count();
    // }
}
