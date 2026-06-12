<?php

namespace Modules\Student\Filament\Resources;

use Modules\Student\Filament\Resources\UserAddressResource\Pages;
use App\Models\UserAddress;
use Filament\Forms;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\Auth;
use Schmeits\FilamentCharacterCounter\Forms\Components\TextInput;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Modules\Student\Filament\Clusters\Settings;

class UserAddressResource extends Resource
{
    protected static ?string $model = UserAddress::class;


    protected static ?int $navigationSort = 2;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    //   protected static ?string $cluster = Settings::class;

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.profile');
    }
    public static function getNavigationLabel(): string
    {
        return __('ms_lang.addresses');
    }
    public static function getModelLabel(): string
    {
        return __('ms_lang.addresses');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.addresses');
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([


                Hidden::make('user_id')->default(auth()->user()->id),

                Select::make('label')
                    ->label(__('ms_lang.label'))
                    ->options([
                        'Home' => __('ms_lang.home'),
                        'Office' => __('ms_lang.office'),
                        'Other' => __('ms_lang.other'),
                    ])
                    ->required()
                    ->columnSpan(2),

                TextInput::make('address_line1')
                    ->label(__('ms_lang.address_line_1'))
                    ->required()
                    ->maxLength(255)
                    ->columnSpan(2),

                TextInput::make('address_line2')
                    ->label(__('ms_lang.address_line_2'))
                    ->maxLength(255)
                    ->columnSpan(2),

                TextInput::make('city')
                    ->label(__('ms_lang.city'))
                    ->required()
                    ->maxLength(100)
                    ->columnSpan(1),

                TextInput::make('state')
                    ->label(__('ms_lang.state_region'))
                    ->maxLength(100)
                    ->columnSpan(1),

                TextInput::make('postal_code')
                    ->label(__('ms_lang.postal_code'))
                    ->maxLength(20)
                    ->columnSpan(1),

                // Select::make('country_id')
                //     ->label(__('ms_lang.country'))
                //     ->relationship('country', 'name')
                //     ->searchable()
                //     ->preload()
                //     // ->required()
                //     ->columnSpan(2),
                TextInput::make('country')
                    ->label(__('ms_lang.country'))
                    ->required()
                    ->maxLength(100)
                    ->columnSpan(1),

                PhoneInput::make('phone')
                    ->label(__('ms_lang.phone'))
                    ->formatOnDisplay()
                    ->formatAsYouType()
                    ->columnSpan(2),

            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn($query) => $query->where('user_id', Auth::id()))
            ->columns([
                Tables\Columns\TextColumn::make('user.name')->label(__('ms_lang.user')),
                Tables\Columns\TextColumn::make('label')->label(__('ms_lang.label')),
                Tables\Columns\TextColumn::make('address_line1')->label(__('ms_lang.address_line1'))->limit(30),
                Tables\Columns\TextColumn::make('address_line2')->label(__('ms_lang.address_line2'))->limit(30),
                Tables\Columns\TextColumn::make('city')->label(__('ms_lang.city')),
                Tables\Columns\TextColumn::make('country.name')->label(__('ms_lang.country')),
                Tables\Columns\TextColumn::make('phone')->label(__('ms_lang.phone')),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUserAddresses::route('/'),
            // 'create' => Pages\CreateUserAddress::route('/create'),
            'edit' => Pages\EditUserAddress::route('/{record}/edit'),
        ];
    }
}
