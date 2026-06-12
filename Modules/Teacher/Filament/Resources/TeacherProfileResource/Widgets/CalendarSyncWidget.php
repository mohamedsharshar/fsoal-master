<?php

namespace Modules\Teacher\Filament\Resources\TeacherProfileResource\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;
use Modules\Notification\Filament\Clusters\Notification;

class CalendarSyncWidget extends Widget
{
    protected static string $view = 'modules.teacher.filament.resources.teacher-profile-resource.widgets.calendar-sync-widget';

    public ?string $statusMessage = null;

    public function mount(): void
    {
        $this->statusMessage = $this->getStatusMessage();
    }

    protected function getStatusMessage(): string
    {
        $user = Auth::user();

        return $user->google_token
            ? '✅ Connected to Google Calendar'
            : '❌ Your Google calendar is not synced yet';
    }

    public function sync(): void
    {
        // Redirect to Google OAuth (this is just a placeholder).
        // Normally you’d return a redirect to route('google.oauth.start');
        Notification::make()
            ->title('Redirecting to Google OAuth...')
            ->success()
            ->send();
    }

    public function disconnect(): void
    {
        $user = Auth::user();
        $user->update([
            'google_token' => null,
        ]);

        $this->statusMessage = $this->getStatusMessage();

        Notification::make()
            ->title('Google Calendar disconnected.')
            ->success()
            ->send();
    }

}
