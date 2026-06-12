<?php

namespace Modules\Parent\Filament\Resources\ReferEarnResource\Pages;

// use App\Models\Notification;
use App\Models\User;
use Modules\Parent\Filament\Resources\ReferEarnResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListReferEarns extends ListRecords
{
    protected static string $resource = ReferEarnResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('generate_referral_code')
                ->label(__('ms_lang.generate_referral_code'))
                ->icon('heroicon-m-sparkles')
                ->color('success')
                ->action(function () {
                    // Get the current user
                    $user = User::find(Auth::id());
                    
                    // Check if user already has a referral code
                    if (!empty($user->referral_code)) {
                        Notification::make()
                            ->title(__('ms_lang.referral_code_exists'))
                            ->warning()
                            ->send();
                        return;
                    }
                    
                    // Generate and save referral code
                    $referralCode = ReferEarnResource::generateReferralCode();
                    $user->referral_code = $referralCode;
                    $user->save();
                    
                    Notification::make()
                        ->title(__('ms_lang.referral_code_generated'))
                        ->body(__('ms_lang.your_referral_code_is', ['code' => $referralCode]))
                        ->success()
                        ->send();
                })
                ->visible(function () {
                    $user = User::find(Auth::id());
                    return empty($user->referral_code);
                }),
        ];
    }
}
