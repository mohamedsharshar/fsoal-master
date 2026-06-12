<?php

namespace Modules\Teacher\Filament\Resources;

use Modules\Teacher\Filament\Resources\PaymentResource\Pages;
use Modules\Teacher\Filament\Resources\PaymentResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Modules\Teacher\Filament\Clusters\Settings;
use Nembie\IbanRule\ValidIban;


class PaymentResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    // protected static ?string $cluster = Settings::class;

    protected static ?int $navigationSort = 4;



    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make(__('ms_lang.bank_info'))
                    ->description(__('ms_lang.Provide payment account details for streamlining withdrawals.'))
                    ->schema([
                        Radio::make('')

                            ->options([
                                'inside' => __('بنك داخل المملكة العربية السعودية'),
                                'outside' => __('بنك خارج المملكة العربية السعودية'),
                            ])
                            ->inline()
                            ->default('inside')
                            ->required(),

                        TextInput::make('bank_name')
                            ->label(__('ms_lang.bank_name'))
                            ->placeholder(__('مثال : بنك مصر'))
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('owner_name')
                            ->label(__('ms_lang.holder_name'))
                            ->placeholder(__('مثال : أمير جابر'))
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('account_number')
                            ->label(__('رقم الحساب البنكي'))
                            ->placeholder(__('مثال : 2222 3333 4444 5555'))
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('iban')
                            ->label(__('IBAN'))
                            ->placeholder(__('مثال : EG56000737828484992'))
                            ->required()
                            ->rules(['regex:/^[A-Z]{2}[0-9A-Z]{13,32}$/'])
                            ->maxLength(34)
                            ->columnSpanFull(),

                        TextInput::make('swift')
                            ->label(__('SWIFT code / كود البنك الدولي'))
                            ->placeholder(__('مثال : ABCD5467xx'))
                            ->required()
                            ->rules(['regex:/^[A-Z0-9]{8}(?:[A-Z0-9]{3})?$/'])
                            ->minLength(8)
                            ->maxLength(11)
                            ->columnSpanFull(),

                        Textarea::make('bank_address')
                            ->label(__('عنوان البنك'))
                            ->placeholder(__('مثال : محافظة النوية مركز السادات المنطقة السكنية الخامسة 10 شارع عمر بن الخطاب'))
                            ->columnSpanFull(),
                    ])
                    ->columns(1)
                    ->extraAttributes([
                    'style' => 'width: 70%;',
                ]),
          ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
            ])
            ->filters([
                //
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
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\EditPayment::route('/{record?}/edit'),

            'edit' => Pages\EditPayment::route('/{record}/edit'),
        ];
    }

    // public static function getNavigationUrl(): string
    // {
    //     return self::getUrl('edit', ['record' => Auth::id()]);
    // }
    public static function getNavigationUrl(): string
    {
        if (Auth::check()) {
            return static::getUrl('edit', parameters: ['record' => Auth::id()]);
        }
    return url('/');

    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.bank_info');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.bank_info');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.bank_info');
    }
    public static function getNavigationGroup(): string
    {
        return __('ms_lang.profile');
    }
}
