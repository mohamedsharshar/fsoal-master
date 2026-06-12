<div>
    <h2 class="text-lg font-bold mb-2">Calendar Sync</h2>

    @if ($user->google_token)
        <p class="mb-4 text-green-600">✅ Connected to Google Calendar</p>

        <x-filament::button
            tag="a"
            href="{{ route('google.disconnect', $user) }}"
            color="danger"
        >
            Disconnect
        </x-filament::button>
    @else
        <p class="mb-4 text-red-600">❌ Your Google calendar is not synced yet</p>

        <x-filament::button
            tag="a"
            href="{{ route('google.oauth.start', $user) }}"
            color="primary"
        >
            Sync Google Calendar
        </x-filament::button>
    @endif

    @if (session('oauth_error'))
        <p class="text-red-600 mt-2">{{ session('oauth_error') }}</p>
    @endif
</div>
