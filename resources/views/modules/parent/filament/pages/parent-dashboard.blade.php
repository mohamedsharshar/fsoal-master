<x-filament-panels::page>
    @if(count($children) > 0)
        <div class="flex justify-between items-center gap-3 mb-6">
            <x-filament::input.wrapper class="w-full max-w-sm">
                <x-filament::input.select
                    wire:model.change="activeChild"
                    placeholder="{{ __('ms_lang.select_child') }}">
                    @foreach ($children as $child)
                        <option value="{{ $child['id'] }}">
                            {{ $child['name'] }} {{ $child['lname'] }}
                        </option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>

            <x-filament::button wire:click="new_child" icon="heroicon-o-plus">
                @lang('ms_lang.add_child')
            </x-filament::button>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

            <x-filament::section>
                <div class="text-sm text-gray-500">@lang('ms_lang.hours_this_month')</div>
                <div class="text-2xl font-bold">{{ $stats['monthHours'] ?? 0 }}</div>
            </x-filament::section>

            <x-filament::section>
                <div class="text-sm text-gray-500">@lang('ms_lang.sessions_completed')</div>
                <div class="text-2xl font-bold">{{ $stats['sessionsCompleted'] ?? 0 }}</div>
            </x-filament::section>


        </div>

        <div class="grid grid-cols-2 md:grid-cols-2 gap-4 mb-6">

            <livewire:modules.parent.filament.widgets.child-subjects-focused-on :id="$activeChild['id']">

            <livewire:modules.parent.filament.widgets.upcoming-sessions :id="$activeChild['id']">

            <livewire:modules.parent.filament.widgets.past-sessions :id="$activeChild['id']">

            <livewire:modules.parent.filament.widgets.messages-announcements :id="$activeChild['id']">

        </div>
    @else
        <div class="flex justify-end items-center gap-3 mb-6">

        </div>
        <div class="flex flex-col items-center justify-center py-12 text-center">
            <div class="mx-auto mb-6 text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>


            <h2 class="text-xl font-bold mb-2">@lang('ms_lang.no_children_found')</h2>
            <p class="text-gray-500 mb-6">@lang('ms_lang.add_first_child_message')</p>

            <x-filament::button class="mt-2" wire:click="new_child" icon="heroicon-o-plus">
                @lang('ms_lang.add_first_child')
            </x-filament::button>

        </div>
    @endif

    {{-- <livewire:modules.parent.filament.widgets.messages-announcements :id="$activeChild['id']"> --}}

    {{-- <x-filament::button wire:click="new_child" icon="heroicon-o-plus">
        @lang('ms_lang.billings')
    </x-filament::button> --}}

    {{-- <div class="flex flex-wrap gap-3 mt-6">
        <x-filament::button wire:click="new_child" icon="heroicon-o-plus">
            @lang('ms_lang.add_child')
        </x-filament::button>
        <x-filament::button wire:click="archive_child" color="danger" icon="heroicon-o-archive-box">
            @lang('ms_lang.archive_child')
        </x-filament::button>
        <x-filament::button wire:click="manage_schedules" icon="heroicon-o-calendar">
            @lang('ms_lang.manage_schedules')
        </x-filament::button>
        <x-filament::button wire:click="contact_support" color="gray" icon="heroicon-o-lifebuoy">
            @lang('ms_lang.contact_support')
        </x-filament::button>
    </div> --}}

</x-filament-panels::page>
