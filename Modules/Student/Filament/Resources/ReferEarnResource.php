<?php

namespace Modules\Student\Filament\Resources;

use Modules\Student\Filament\Resources\ReferEarnResource\Pages;
use Modules\Student\Filament\Resources\ReferEarnResource\RelationManagers;
use App\Models\ReferEarn;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Filament\Notifications\Notification;

class ReferEarnResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?int $navigationSort = 8;

    // protected static ?string $navigationIcon = 'heroicon-o-gift';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Form is not used since we're generating directly
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn(Builder $query) => $query->where('id', Auth::id()))
            ->columns([
                Tables\Columns\TextColumn::make('referral_code')
                    ->label(__('ms_lang.referral_code'))
                    ->searchable()
                    ->formatStateUsing(function ($state) {
                        if (!$state) {
                            return __('ms_lang.no_referral_code');
                        }

                        if (strlen($state) >= 6) {
                            $part1 = substr($state, 0, 3);
                            $part2 = substr($state, 3, 3);
                            $part3 = substr($state, 6);
                            return url('referral_link/'. $part1 . $part2 . $part3);
                        }

                        return url('referral_link/' . $state);
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('generate_referral_code')
                    ->label(__('ms_lang.generate_referral_code'))
                    ->icon('heroicon-m-sparkles')
                    ->color('success')
                    ->action(function (User $record) {
                        $referralCode = self::generateReferralCode();
                        $record->referral_code = $referralCode;
                        $record->save();

                        Notification::make()
                            ->title(__('ms_lang.referral_code_generated'))
                            ->body(__('ms_lang.your_referral_code_is', ['code' => $referralCode]))
                            ->success()
                            ->send();
                    })
                    ->visible(fn($record) => empty($record->referral_code))
                    ->disabled(fn($record) => !empty($record->referral_code)),

                Tables\Actions\Action::make('copy_referral_code')
                    ->label(__('ms_lang.copy_referral_code'))
                    ->icon('heroicon-m-clipboard')
                        ->extraAttributes(fn (User $record)=>[
                            'x-data' => '{}',
                            'x-on:click' => "navigator.clipboard.writeText('".url('referral_link/' . $record->referral_code)."').then(() => { \$wire.dispatchNotification({ title: '".__('ms_lang.referral_code_copied')."', type: 'success' }); });"
                        ])
                    ->action(function (User $record) {
                        Notification::make()
                            ->title(__('ms_lang.referral_code_copied'))
                            ->success()
                            ->send();
                    })
                    ->visible(fn($record) => !empty($record->referral_code)),

                Tables\Actions\Action::make('share_referral')
                    ->label(__('ms_lang.share_referral'))
                    ->icon('heroicon-m-share')
                    ->color('info')
                    ->form([
                        ViewField::make('share_options')
                            ->view('student::filament.share_referral', fn($record) => ['link' => url('/referral/' . $record->referral_code)])
                            ->formatStateUsing(function ($record) {
                             return [
                                    'link' => url('referral_link/' . $record->referral_code),
                                    'code' => $record->referral_code,
                                    'message' => __('ms_lang.check_out_my_referral_link', [
                                        'link' => url('referral_link/' . $record->referral_code)
                                    ]),
                                ];
                            }),

                    ])
                    ->modalHeading(__('ms_lang.share_your_referral'))
                    ->modalSubmitAction(false)
                    ->visible(fn($record) => !empty($record->referral_code)),


            ])
            ->bulkActions([
                // Remove bulk actions since we're only showing one record
            ])
            ->emptyStateHeading(__('ms_lang.no_user_data'))
            ->emptyStateDescription(__('ms_lang.create_referral_code_prompt'));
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
            'index' => Pages\ListReferEarns::route('/'),

        ];
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.refer_earn');
    }

    public static function getModelLabel(): string
    {
        return __('ms_lang.refer_earn');
    }

    public static function getPluralModelLabel(): string
    {
        return __('ms_lang.refer_earn');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }


    public static function generateReferralCode(): string
    {
        $characters = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // Removed O,0,I,1
        $maxAttempts = 100;
        $codeLength = 10;

        for ($attempt = 0; $attempt < $maxAttempts; $attempt++) {
            $code = '';

            for ($i = 0; $i < $codeLength; $i++) {
                $code .= $characters[rand(0, strlen($characters) - 1)];
            }


            if (!User::where('referral_code', $code)->exists()) {
                return $code;
            }
        }

        $timestamp = substr((string) time(), -4);
        $baseCode = '';

        for ($i = 0; $i < ($codeLength - 4); $i++) {
            $baseCode .= $characters[rand(0, strlen($characters) - 1)];
        }

        return $baseCode . $timestamp;
    }

    public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.other');
    }
}
