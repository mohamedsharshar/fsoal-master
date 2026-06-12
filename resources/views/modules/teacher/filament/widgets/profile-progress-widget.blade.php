<x-filament::widget>
    <x-filament::card>
        @php
            $progress = $this->getProfileProgress();
        @endphp

        <div class="flex items-center justify-between mb-2">
            <h2 class="text-lg font-bold">Complete your profile</h2>
            <span class="text-sm text-gray-500">
                {{ $progress['completed'] }}/{{ $progress['total'] }}
            </span>
        </div>

        <p class="text-sm text-gray-600 mb-4">
            Complete your profile to start getting bookings
        </p>

        <div class="w-full bg-gray-200 rounded-full h-2.5 mb-4">
            <div class="bg-green-500 h-2.5 rounded-full" style="width: {{ $progress['percent'] }}%"></div>
        </div>

        <ul class="space-y-1">
            @foreach ($progress['steps'] as $step => $done)
                <li class="flex items-center gap-2 text-sm">
                    @if ($done)
                        <x-heroicon-s-check-circle class="w-4 h-4 text-green-500" />
                    @else
                        <x-heroicon-s-x-circle class="w-4 h-4 text-red-500" />
                    @endif
                    <span>{{ $step }}</span>
                </li>
            @endforeach
        </ul>
    </x-filament::card>
</x-filament::widget>
