<?php

namespace Modules\Parent\Filament\Resources;

use Filament\Forms\Components\Hidden;
use Modules\Parent\Filament\Resources\UserAddressResource\Pages;
use App\Models\UserAddress;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;
use Modules\Parent\Filament\Clusters\Settings;

class UserAddressResource extends Resource
{
    protected static ?string $model = UserAddress::class;


    protected static ?int $navigationSort = 2;
    // protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    // protected static ?string $cluster = Settings::class;


    public static function getNavigationGroup(): string
    {
        return __('ms_lang.account_settings');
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
        ->query(
            static::getModel()::query()->where('user_id', auth()->id())
        )
            ->columns([
                Split::make([
                    IconColumn::make('label')
                        ->default('')
                        ->icon(fn() => 'heroicon-o-building-office')
                        ->grow(false)
                        ->width('60px')

                        ->extraAttributes([
                            'style' => '
                            background-color: #f5f0ff; /* الخلفية البنفسجية الفاتحة */
                            color: #7c3aed; /* لون الأيقونة بنفسجي غامق */
                            border-radius: 12px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            height: 50px;
                            width: 50px;
                            font-size: 26px;
                            margin: auto;
                                 ',
                        ]),

                    Stack::make([
                        TextColumn::make('label')->weight('bold'),
                        TextColumn::make('address_line1'),
                        TextColumn::make('phone'),
                    ]),
                ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('')
                    ->icon('heroicon-o-pencil-square')
                    ->extraAttributes([
                        'class' => 'border rounded-md p-2',
                        'style' => '
            display:inline-flex;
            align-items:center;
            justify-content:center;
            color:#000 !important;
            font-size:28px !important;
        ',
                    ])
                    ->iconButton()
                    ->after(function ($record, $livewire) {
                        $livewire->dispatch('record-saved-successfully');
                    }),

                Tables\Actions\DeleteAction::make()
                    ->modalHeading('')
                    ->modalDescription('')
                    ->modalIcon('heroicon-o-exclamation-triangle')
                    ->modalIconColor('danger')
                    ->modalContent(function ($record) {
                        if ($record->file && str_contains($record->file, ['.jpg', '.jpeg', '.png', '.gif'])) {
                            return view('teacher::filament.experiences.delete-modal', [
                                'record' => $record,
                            ]);
                        }

                        return view('teacher::filament.experiences.delete-modal', [
                            'record' => null,
                        ]);
                    })
                    ->label('')
                    ->icon('heroicon-o-trash')
                    ->extraAttributes([
                        'class' => 'border rounded-md p-2',
                        'style' => '
                                    display:inline-flex;
                                    align-items:center;
                                    justify-content:center;
                                    margin-left:6px;
                                    margin-right:5px;
                                    color:#000 !important;
                                    font-size:28px !important;
                                ',
                    ])
                    ->iconButton(),
            ])
            ->bulkActions([]);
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
            // 'edit' => Pages\EditUserAddress::route('/{record}/edit'),
        ];
    }
}
