<x-filament::widget>
    <x-filament::card class="!p-4">
        @php
            $data = $this->getData();
        @endphp

        <div class="flex items-center justify-between w-full">
            <div class="flex items-center justify-between gap-3">
                @if ($data['percent'] >= 80)
                    <div style="background-color:lightgreen; border-radius: 999px;" class="p-4">
                        <x-heroicon-s-check class="w-4 h-4 text-gray-700 dark:text-gray-300" style="font-weight: bold;" />
                    </div>
                @else
                    <div style="background-color: lightpink; border-radius: 999px;" class="p-4">
                        <x-heroicon-s-x-mark class="w-4 h-4 text-gray-700 dark:text-gray-300" style="font-weight: bold;" />
                    </div>
                @endif
                {{-- Left: Title + Description --}}
                <div x-data="{ open: false }">
                    <h3 class="font-semibold text-gray-900 dark:text-white flex items-center gap-1">
                        @lang('ms_lang.Complete your profile')
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        @lang('ms_lang.Complete your profile to start getting bookings')
                        <button 
                            type="button" 
                            @click="open = !open" 
                            class="text-red-600 hover:underline ml-1"
                        >
                            <span x-show="!open" style="text-decoration: underline; color:black; font-weight: bold;">@lang('ms_lang.more')</span>
                            <span x-show="open" style="text-decoration: underline; color:black; font-weight: bold;">@lang('ms_lang.less')</span>
                        </button>
                    </p>

                    {{-- Collapsible details --}}
                    <div x-show="open" x-transition class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                        <ol class="list-decimal list-inside space-y-1">
                            <li>1. @lang('ms_lang.Profile needs to be at least 80% completed.')</li>
                            <li>2. @lang('ms_lang.Please select the preferred languages and lesson prices.')</li>
                            <li>3. @lang('ms_lang.After verifying account settings, mark your availability calendar to start teaching.')</li>
                        </ol>
                    </div>
                </div>
            </div>

            {{-- Right: Progress --}}
            <div class="text-right w-content">
                <div class="flex items-center gap-1 justify-end mb-2">
                    <span class="font-semibold">{{ $data['completed'] }}/{{ $data['total'] }}</span>
                    <span class="text-sm text-gray-600 dark:text-gray-400">@lang('ms_lang.Profile progress')</span>
                </div>

                {{-- Segmented Progress Bar --}}
                <div class="flex gap-1 justify-end">
                    @foreach ($data['steps'] as $step => $done)
                        <div class="h-3 w-12 rounded" style="{{ $done ? 'background-color:lightgreen;' : 'background-color:lightgrey;' }} width:3rem;">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </x-filament::card>
</x-filament::widget>
