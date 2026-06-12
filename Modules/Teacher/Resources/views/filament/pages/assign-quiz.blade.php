<x-filament-panels::page>
    <div class="space-y-8 rtl:text-right">

        @if ($tab == 'choosing')
            <div class="mb-4">
                {{ $this->searchForm }}
            </div>

            {{-- Table --}}
            <div class="overflow-x-auto bg-white rounded-xl shadow-sm border">
                @if ($type == 'student' && !$search)
                    <div class="flex flex-col justify-center items-center w-full" style="height: 460px;">
                        <img src="{{ asset('uploads/images/student-search.png') }}" alt="no students"
                            style="width: 250px; height: 250px;">
                        <div class="font-semibold text-3xl">
                            @lang('ms_lang.search_for_student')
                        </div>
                    </div>
                @else
                    <table class="w-full text-center text-black">
                        <thead class="bg-gray-50 text-black font-semibold" style="font-size: 20px;">
                            <tr>
                                <th class="px-4 py-3">@lang('ms_lang.choose')</th>
                                <th class="px-4 py-3">
                                    {{ $type == 'student' ? __('ms_lang.student_name') : __('ms_lang.class_title') }}
                                </th>
                                @if ($type != 'student')
                                    <th class="px-4 py-3">@lang('ms_lang.stage')</th>
                                    <th class="px-4 py-3">@lang('ms_lang.subject')</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($records as $record)
                                <tr class="border-t hover:bg-gray-50" style="font-size: 16;">
                                    <td class="px-4 py-3">
                                        <x-filament::input.checkbox wire:model.change='selectedRecords'
                                            value="{{ $record->id }}" class="w-6 h-6" />
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $type == 'student' ? "$record->name $record->lname" : $record->title }}
                                    </td>
                                    @if ($type != 'student')
                                        <td class="px-4 py-3">{{ $record->gradeLevel->name }}</td>
                                        <td class="px-4 py-3">{{ $record->subject->name }}</td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        @endif

        @if ($tab == 'schedule')
            <div class="overflow-x-auto bg-white rounded-xl shadow-sm border">
                {{ $this->scheduleForm }}
            </div>
        @endif

        {{-- Bottom Buttons --}}
        <div class="flex justify-between items-center mt-6 gap-4">
            <x-filament::button class="w-full" color="primary" wire:click="confirmAssign">
                @lang('ms_lang.confirm_assigning_now')
            </x-filament::button>

            <x-filament::button class="w-full" color="primary" outlined outlined icon="heroicon-o-clock"
                wire:click="changeTab('schedule')">
                @lang('ms_lang.schedule')
            </x-filament::button>

        </div>

    </div>
</x-filament-panels::page>
