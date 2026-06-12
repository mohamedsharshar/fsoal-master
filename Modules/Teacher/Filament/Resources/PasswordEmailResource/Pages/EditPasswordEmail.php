<?php

namespace Modules\Teacher\Filament\Resources\PasswordEmailResource\Pages;

use App\Models\Verification;
use Illuminate\Support\Str;
use Modules\Auth\Emails\VerifyChangeUserMail;
use Modules\Teacher\Filament\Resources\PasswordEmailResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Modules\Auth\Emails\PasswordChangeNotification;
use Modules\Auth\Emails\EmailChangeNotification;

class EditPasswordEmail extends EditRecord
{
    protected static string $resource = PasswordEmailResource::class;
    protected static bool $canCreateAnother = false;

    public string $verification_code = '';
    public array $otpDigits = ['', '', '', '', '', ''];
    public int $time_remaining = 60;
    public int $tries_count = 3;
    public int $count = 3;
    public bool $showError = false;

    protected $listeners = [
        'start_timer_filament' => 'startTimerFilament',
        'timer-expired' => 'handleTimerExpired',
    ];

    public function getBreadcrumbs(): array
    {
        return [];
    }

    public function getTitle(): string
    {
        return '';
    }

    public function mount($record = null): void
    {
        parent::mount($record);
        $this->resetVerificationState();

        $this->form->fill([
            'email' => Auth::user()->email,
        ]);
    }

    public function getSubNavigation(): array
    {
        if (filled($cluster = static::getCluster())) {
            return $this->generateNavigationItems($cluster::getClusteredComponents());
        }

        return [];
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function getFormActions(): array
    {
        return [];
    }

    public function updatePassword(array $data): void
    {
        $currentPassword = data_get($data, 'current_password');

        if (!$currentPassword || !Hash::check($currentPassword, Auth::user()->password)) {
            Notification::make()
                ->title(__('ms_lang.error'))
                ->body(__('ms_lang.current_password_incorrect'))
                ->danger()
                ->send();
            return;
        }

        $user = Auth::user();
        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        Auth::logoutOtherDevices($data['password']);

        request()->session()->regenerate();

        Mail::to($user->email)->send(new PasswordChangeNotification(now()->format('F j, Y, g:i A')));

        $this->dispatch('record-updated-successfully');

        $this->form->fill([
            'current_password' => '',
            'password' => '',
            'password_confirmation' => '',
            'password_strength' => null,
        ]);

        Notification::make()
            ->title(__('ms_lang.success'))
            ->body(__('ms_lang.password_updated_successfully'))
            ->success()
            ->send();
    }

    public function sendVerificationCode(array $data): void
    {
        $currentPassword = data_get($data, 'current_password_email');

        if (!$currentPassword || !Hash::check($currentPassword, Auth::user()->password)) {
            Notification::make()
                ->title(__('ms_lang.error'))
                ->body(__('ms_lang.current_password_incorrect'))
                ->danger()
                ->send();
            return;
        }

        $oldEmail = data_get($data, 'email');
        $newEmail = data_get($data, 'new_email');

        if (!$newEmail || $newEmail === Auth::user()->email) {
            Notification::make()
                ->title(__('ms_lang.error'))
                ->body(__('ms_lang.new_email_same_as_current'))
                ->danger()
                ->send();
            return;
        }

        $verificationCode = random_int(100000, 999999);
        $user = Auth::user();

        session([
            'email_verification_code' => $verificationCode,
            'new_email' => $newEmail,
            'verification_code_expires' => now()->addMinutes(10),
        ]);

        $verificationData = Verification::create([
            'type' => 'teacher',
            'user_id' => $user->id,
            'code' => $verificationCode,
            'token' => Str::random(60),
            'email' => $user->email,
            'phone' => $user->phone,
            'expire' => time() + (60 * 60),
        ]);

        Mail::to($user->email)->send(new VerifyChangeUserMail($verificationData, $user));

        Notification::make()
            ->title(__('ms_lang.verification_code_sent'))
            ->body(__('ms_lang.verification_code_sent_to') . ': ' . $user->email)
            ->success()
            ->send();

        $this->resetVerificationState();
        $this->dispatch('open-modal', id: 'email-otp-modal');
        $this->dispatch('start_timer_filament');
    }

    public function resendVerificationCode(): void
    {
        if ($this->count <= 0) {
            Notification::make()
                ->title(__('ms_lang.error'))
                ->body(__('لقد تم تجاوز حد الطلبات في الساعة الماضية'))
                ->danger()
                ->send();
            return;
        }

        $newEmail = session('new_email');

        if (!$newEmail) {
            Notification::make()
                ->title(__('ms_lang.error'))
                ->body(__('ms_lang.verification_session_expired'))
                ->danger()
                ->send();
            return;
        }

        $verificationCode = random_int(100000, 999999);
        $user = Auth::user();

        session([
            'email_verification_code' => $verificationCode,
            'verification_code_expires' => now()->addMinutes(10),
        ]);

        $verificationData = Verification::create([
            'type' => 'teacher',
            'user_id' => $user->id,
            'code' => $verificationCode,
            'token' => Str::random(60),
            'email' => $user->email,
            'phone' => $user->phone,
            'expire' => time() + (60 * 60),
        ]);

        Mail::to($user->email)->send(new VerifyChangeUserMail($verificationData, $user));

        $this->count--;
        $this->time_remaining = 60;
        $this->tries_count = 3;

        Notification::make()
            ->title(__('ms_lang.verification_code_sent'))
            ->body(__('ms_lang.verification_code_sent_to') . ': ' . $user->email)
            ->success()
            ->send();

        $this->dispatch('start_timer_filament');
    }

    public function verifyEmailCode(): void
    {
        $this->showError = false;

        $code = $this->verification_code;

        if (strlen($code) !== 6) {
            Notification::make()
                ->title(__('ms_lang.error'))
                ->body(__('ms_lang.please_enter_complete_code'))
                ->danger()
                ->send();
            return;
        }

        $storedCode = session('email_verification_code');
        $expiresAt = session('verification_code_expires');
        $newEmail = session('new_email');

        if (!$storedCode || !$expiresAt || !$newEmail) {
            Notification::make()
                ->title(__('ms_lang.error'))
                ->body(__('ms_lang.verification_session_expired'))
                ->danger()
                ->send();
            $this->dispatch('close-modal', id: 'email-otp-modal');
            return;
        }

        if (now()->greaterThan($expiresAt)) {
            Notification::make()
                ->title(__('ms_lang.error'))
                ->body(__('ms_lang.verification_code_expired'))
                ->danger()
                ->send();
            $this->dispatch('close-modal', id: 'email-otp-modal');
            return;
        }

        if ($code != $storedCode) {
            $this->showError = true;

            $this->tries_count--;

            if ($this->tries_count <= 0) {
                session()->forget(['email_verification_code', 'new_email', 'verification_code_expires']);

                Notification::make()
                    ->title(__('ms_lang.error'))
                    ->body(__('ms_lang.max_tries_exceeded'))
                    ->danger()
                    ->duration(5000)
                    ->send();

                $this->dispatch('close-modal', id: 'email-otp-modal');
                $this->resetVerificationState();
                return;
            }

            $this->otpDigits = ['', '', '', '', '', ''];
            $this->verification_code = '';

            Notification::make()
                ->title(__('ms_lang.error'))
                ->body(__('auth.invalid_otp') . ' (' . __('ms_lang.tries_remaining') . ': ' . $this->tries_count . ')')
                ->danger()
                ->send();

            $this->dispatch('focus-first-otp');
            return;
        }

        $user = Auth::user();
        $oldEmail = $user->email;

        $user->update([
            'email' => $newEmail,
            'email_verified_at' => now(),
        ]);

        session()->forget(['email_verification_code', 'new_email', 'verification_code_expires']);

        Mail::to($oldEmail)->queue(
            new EmailChangeNotification($newEmail, false)
        );

        Mail::to($newEmail)->queue(
            new EmailChangeNotification($newEmail, true)
        );

        $this->dispatch('record-updated-successfully');

        $this->dispatch('close-modal', id: 'email-otp-modal');

        $this->form->fill([
            'email' => $newEmail,
            'new_email' => '',
            'current_password_email' => '',
        ]);

        $this->resetVerificationState();

        Notification::make()
            ->title(__('ms_lang.success'))
            ->body(__('ms_lang.email_updated_successfully'))
            ->success()
            ->send();
    }

    public function updatedOtpDigits($value, $key): void
    {
        $this->verification_code = implode('', $this->otpDigits);

        if (strlen($this->verification_code) === 6) {
            $this->verifyEmailCode();
        }
    }

    public function handleTimerExpired(): void
    {
        $this->time_remaining = 0;
    }

    public function startTimerFilament(): void
    {
        $this->time_remaining = 60;
    }

    protected function resetVerificationState(): void
    {
        $this->time_remaining = 60;
        $this->tries_count = 3;
        $this->count = 3;
        $this->verification_code = '';
        $this->otpDigits = ['', '', '', '', '', ''];
        $this->showError = false;
    }

    public function mutateFormDataBeforeSave(array $data): array
    {
        return [];
    }

}
