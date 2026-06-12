<?php

namespace Modules\Userprofile\Filament\Resources\TutorActiveResource\Pages;

use App\Models\User;
use App\Models\Verification;
use Modules\Userprofile\Filament\Resources\TutorActiveResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Modules\Auth\Emails\ForceSetUserPassword;

class CreateTutorActive extends CreateRecord
{
    protected static string $resource = TutorActiveResource::class;


    protected function getHeaderActions(): array
    {
        return [

            Actions\CreateAction::make('back')
                ->label(__('ms_lang.back_to_list'))
                ->icon('heroicon-o-arrow-left')
                ->url(fn() => static::getResource()::getUrl('index'))
                ->color('gray'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    public function mutateFormDataBeforeCreate(array $data): array
    {
        $data['force_reset_pswrd'] = 1;
        $data['email_verified_at'] = null;
        $data['status'] = 'active';
        $data['register_steps'] = 8;

        return $data;
    }


    public function afterCreate()
    {
        $user = $this->getRecord();

        $token = Password::createToken($user);

        $verification = Verification::create([
            'type' => 'teacher',
            'user_id' => $user->id,
            'code' => rand(100000, 999999),
            'token' => $token,
            'email' => $user->email,
            'phone' => $user->phone,
            'expire' => time() + 60 * 60 * 24 * 2, // 1 hour expiration 
        ]);

        // Send the password reset email
        Mail::to($user->email)->send(new ForceSetUserPassword($verification));

        Notification::make()
            ->success()
            ->title(__('ms_lang.password_set_mail_sent'))
            ->send();

    }
}
