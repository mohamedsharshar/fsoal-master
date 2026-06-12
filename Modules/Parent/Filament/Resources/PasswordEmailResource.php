<?php

namespace Modules\Parent\Filament\Resources;

use Filament\Forms\Components\Placeholder;
use Modules\Parent\Filament\Resources\PasswordEmailResource\Pages;
use App\Models\User;
use Closure;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Forms\Get;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Modules\Parent\Filament\Clusters\Settings;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Section;
use Filament\Notifications\Notification;
use Illuminate\Validation\ValidationException;
use Filament\Forms\Components\View;

class PasswordEmailResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?int $navigationSort = 5;
    // protected static ?string $navigationIcon = 'heroicon-o-lock-closed';
    // protected static ?string $cluster = Settings::class;

    public static function getNavigationGroup(): string
    {
        return __('ms_lang.account_settings');
    }
    public static function getNavigationLabel(): string
    {
        return __('ms_lang.password_email');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.password_email');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.password_email');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->extraAttributes(['class' => 'w-full p-0 shadow-none'])
                    ->schema([
                        Forms\Components\Placeholder::make('security_header')
                            ->label(false)
                            ->content(__('ms_lang.security_settings'))
                            ->extraAttributes([
                                'style' => '
                                    font-size: 30px;
                                    font-weight: 600;
                                    color: #111827;
                                    margin-bottom: 0;
                                    line-height: 1.1;
                                    text-align: right;
                                ',
                            ])
                            ->columnSpanFull(),

                        Forms\Components\Placeholder::make('security_description')
                            ->label('')
                            ->content(__('ms_lang.manage_login_info'))
                            ->extraAttributes([
                                'style' => '
                                    font-size: 15px;
                                    color: #4b5563;
                                    margin-top: 0;
                                    margin-bottom: 20px;
                                    text-align: right;
                                ',
                            ])
                            ->columnSpanFull(),

                        Forms\Components\Tabs::make('security_tabs')
                            ->contained(false)
                            ->persistTabInQueryString()
                            ->tabs([
                                Forms\Components\Tabs\Tab::make(__('ms_lang.change_password'))
                                    ->extraAttributes(['class' => 'rtl:text-right !px-4 !py-3 !text-base !font-medium !rounded-xl !text-gray-600 transition duration-150 ease-in-out hover:!bg-gray-100 data-[selected=true]:!bg-emerald-50 data-[selected=true]:!text-emerald-700 data-[selected=true]:!border-emerald-200 border border-transparent'])
                                    ->schema([
                                        Forms\Components\Fieldset::make(__('ms_lang.change_password'))
                                            ->label(false)
                                            ->schema([
                                                Forms\Components\TextInput::make('current_password')
                                                    ->label(__('ms_lang.current_password'))
                                                    ->password()
                                                    ->revealable()
                                                    ->requiredWith('password,password_confirmation')
                                                    ->validationAttribute(__('ms_lang.current_password'))
                                                    ->extraAttributes([
                                                        'class' => 'bg-white rounded-lg',
                                                        'style' => 'width:50%;',
                                                    ]),

                                                Forms\Components\TextInput::make('password')
                                                    ->label(__('ms_lang.new_password'))
                                                    ->revealable()
                                                    ->password()
                                                    ->minLength(8)
                                                    ->requiredWith('current_password,password_confirmation')
                                                    ->validationAttribute(__('ms_lang.new_password'))
                                                    ->rule(function () {
                                                        return function ($attribute, $value, $fail) {
                                                            if (!$value) return;

                                                            if (Hash::check($value, Auth::user()->password)) {
                                                                $fail(__('ms_lang.new_password_same_as_current'));
                                                            }

                                                            $hasUppercase = preg_match('/[A-Z]/', $value);
                                                            $hasLowercase = preg_match('/[a-z]/', $value);
                                                            $hasNumber = preg_match('/[0-9]/', $value);
                                                            $hasSpecialChar = preg_match('/[^A-Za-z0-9]/', $value);

                                                            $strength = 0;
                                                            if ($hasUppercase) $strength++;
                                                            if ($hasLowercase) $strength++;
                                                            if ($hasNumber) $strength++;
                                                            if ($hasSpecialChar) $strength++;
                                                            if (strlen($value) >= 8) $strength++;

                                                            if ($strength < 3) {
                                                                $fail(__('ms_lang.password_weak'));
                                                            }
                                                        };
                                                    })
                                                    ->afterStateUpdated(function ($state, $set) {
                                                        if (!$state) return;

                                                        $hasUppercase = preg_match('/[A-Z]/', $state);
                                                        $hasLowercase = preg_match('/[a-z]/', $state);
                                                        $hasNumber = preg_match('/[0-9]/', $state);
                                                        $hasSpecialChar = preg_match('/[^A-Za-z0-9]/', $state);

                                                        $strength = 0;
                                                        if ($hasUppercase) $strength++;
                                                        if ($hasLowercase) $strength++;
                                                        if ($hasNumber) $strength++;
                                                        if ($hasSpecialChar) $strength++;
                                                        if (strlen($state) >= 8) $strength++;

                                                        $strengthLevel = 'weak';
                                                        if ($strength >= 4) $strengthLevel = 'medium';
                                                        if ($strength >= 5) $strengthLevel = 'strong';

                                                        $set('password_strength', $strengthLevel);
                                                    })
                                                    ->live(onBlur: true)
                                                    ->extraAttributes([
                                                        'class' => 'bg-white rounded-lg',
                                                        'style' => 'width:50%;',
                                                    ]),

                                                Forms\Components\ViewField::make('password_strength')
                                                    ->view('filament.components.password-strength')
                                                    ->hidden(fn($get) => !$get('password'))
                                                    ->columnSpanFull(),

                                                Forms\Components\TextInput::make('password_confirmation')
                                                    ->label(__('ms_lang.password_confirmation'))
                                                    ->same('password')
                                                    ->password()
                                                    ->revealable()
                                                    ->requiredWith('current_password,password')
                                                    ->validationAttribute(__('ms_lang.password_confirmation'))
                                                    ->extraAttributes([
                                                        'class' => 'bg-white rounded-lg',
                                                        'style' => 'width:50%;',
                                                    ]),

                                                Forms\Components\Actions::make([
                                                    Action::make('updatePassword')
                                                        ->label(__('ms_lang.save'))
                                                        ->button()
                                                        ->color('primary')
                                                        ->extraAttributes(['class' => '!bg-indigo-600 hover:!bg-indigo-700 !text-white !font-bold !rounded-xl !shadow-lg'])
                                                        ->action(function ($livewire) {
                                                            $livewire->form->validate();

                                                            $data = $livewire->form->getState();
                                                            $livewire->updatePassword($data);
                                                        })
                                                        ->size('xl')
                                                        ->extraAttributes([
                                                            'class' => 'w-full',
                                                            'style' => 'width:50%;'
                                                        ]),
                                                ])->columnSpanFull(),
                                            ])
                                            ->columns(1)
                                            ->extraAttributes(['class' => 'p-0 my-4']),
                                    ]),

                                Forms\Components\Tabs\Tab::make(__('ms_lang.change_email'))
                                    ->extraAttributes(['class' => 'rtl:text-right !px-4 !py-3 !text-base !font-medium !rounded-xl !text-gray-600 transition duration-150 ease-in-out hover:!bg-gray-100 data-[selected=true]:!bg-emerald-50 data-[selected=true]:!text-emerald-700 data-[selected=true]:!border-emerald-200 border border-transparent'])
                                    ->schema([
                                        Forms\Components\Fieldset::make(__('ms_lang.change_email'))
                                            ->label(false)
                                            ->schema([
                                                Forms\Components\TextInput::make('email')
                                                    ->label(__('ms_lang.current_email'))
                                                    ->email()
                                                    ->readOnly()
                                                    ->default(fn() => Auth::user()->email)
                                                    ->extraAttributes([
                                                        'class' => 'bg-white rounded-lg',
                                                        'style' => 'width:50%;',
                                                    ]),

                                                Forms\Components\TextInput::make('new_email')
                                                    ->label(__('ms_lang.new_email'))
                                                    ->email()
                                                    ->unique(column: 'email', ignoreRecord: true)
                                                    ->requiredWith('current_password_email')
                                                    ->validationAttribute(__('ms_lang.new_email'))
                                                    ->extraAttributes([
                                                        'class' => 'bg-white rounded-lg',
                                                        'style' => 'width:50%;',
                                                    ]),

                                                Forms\Components\TextInput::make('current_password_email')
                                                    ->label(__('ms_lang.current_password'))
                                                    ->password()
                                                    ->revealable()
                                                    ->requiredWith('new_email')
                                                    ->validationAttribute(__('ms_lang.current_password'))
                                                    ->extraAttributes([
                                                        'class' => 'bg-white rounded-lg',
                                                        'style' => 'width:50%;',
                                                    ]),

                                                Forms\Components\Actions::make([
                                                    Action::make('sendVerificationCode')
                                                        ->label(__('ms_lang.send_verification_code'))
                                                        ->button()
                                                        ->color('primary')
                                                        ->extraAttributes(['class' => '!bg-indigo-600 hover:!bg-indigo-700 !text-white !font-bold !rounded-xl !shadow-lg'])
                                                        ->action(function ($livewire) {
                                                            $livewire->form->validate();

                                                            $data = $livewire->form->getState();
                                                            $livewire->sendVerificationCode($data);
                                                        })
                                                        ->size('xl')
                                                        ->extraAttributes([
                                                            'class' => 'w-full',
                                                            'style' => 'width:50%;'
                                                        ]),
                                                ])->columnSpanFull(),
                                            ])
                                            ->columns(1)
                                            ->extraAttributes(['class' => 'p-0 my-4']),
                                    ]),
                            ])
                            ->extraAttributes(['class' => 'w-full flex flex-row space-x-2 space-x-reverse rtl:space-x-2 rtl:space-x-reverse border border-gray-200 rounded-xl bg-gray-50 p-1'])
                            ->columnSpanFull(),

                            View::make('filament.components.email-otp-modal')
                                ->live(),
                    ])
                    ->columns(1)
                    ->columnSpanFull(),
            ])
            ->columns(1);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([])
            ->filters([])
            ->headerActions([
                Tables\Actions\Action::make('editFirst')
                    ->label(__('ms_lang.edit_password'))
                    ->color('warning')
                    ->icon('heroicon-o-pencil')
                    ->url(fn() => static::getUrl('edit', [
                        'record' => User::query()->first()?->id,
                    ])),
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
            'index' => Pages\EditPasswordEmail::route('/{record?}/edit'),
            'edit' => Pages\EditPasswordEmail::route('/{record}/edit'),
        ];
    }

    public static function getNavigationUrl(): string
    {
        if (!Auth::check()) {
            return '#';
        }
        return static::getUrl('edit', ['record' => Auth::id()]);
    }
}
