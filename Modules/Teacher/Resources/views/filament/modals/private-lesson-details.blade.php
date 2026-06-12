{{-- Modal Content --}}
<div class="space-y-4">
    {{-- Teacher Card --}}
    <div class="bg-white border border-purple-100 rounded-2xl p-5 flex flex-col sm:items-start sm:space-x-5">
        {{-- Profile Image --}}
        <div class="w-full flex gap-3">
            <img src="{{ img_chk_exist($student->img) }}" alt="Teacher photo"
                class="w-24 h-24 rounded-md object-cover mx-auto sm:mx-0 shadow-sm" />

            {{-- Info --}}
            <div class="flex-1 space-y-1">

                <h2 class="text-lg font-semibold text-gray-900">
                    {{ $student->name . ' ' . $student->lname }}
                </h2>

                <div class="flex items-center space-x-1 rtl:space-x-reverse">
                    <x-filament::icon icon="heroicon-s-star" class="w-5 h-5 text-yellow-400" />
                    <span class="font-medium text-gray-800">{{ $student->user_average_rating ?: '0.00' }}</span>
                    <span class="text-base text-gray-500">({{ $student->userRates?->count() ?: 0 }})</span>
                </div>

            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-center gap-3 text-xs text-black">

            <x-filament::badge color="black" class="bg-white shadow-lg">
                <x-filament::icon icon="heroicon-o-academic-cap" class="w-5 inline-block"
                    style="color: rgba(122, 87, 217, 1); font-weight: 600;" />
                {{ $student->stages->first()?->name }}
            </x-filament::badge>

            <x-filament::badge color="black" class="bg-white shadow-lg">
                <x-filament::icon icon="heroicon-o-book-open" class="w-5 inline-block"
                    style="color: rgba(122, 87, 217, 1); font-weight: 600;" />
                {{ $student->curriculums->first()?->name }}
            </x-filament::badge>

            <x-filament::badge color="black" class="bg-white shadow-lg">
                <x-filament::icon icon="heroicon-o-calendar-days" class="w-5 inline-block"
                    style="color: rgba(122, 87, 217, 1); font-weight: 600;" />
                {{ parseDate($record->class_start_time)?->translatedFormat('d M, Y') }}
            </x-filament::badge>

            <x-filament::badge color="black" class="bg-white shadow-lg"><x-filament::icon icon="heroicon-o-clock"
                    class="w-5 inline-block" style="color: rgba(122, 87, 217, 1); font-weight: 600;" />
                {{ $record->duration_minutes }} {{ App::isLocale('ar') ? 'د' : 'm' }} /
                {{ parseDate($record->class_start_time)?->translatedFormat('h:i A') }}
            </x-filament::badge>


        </div>
    </div>

    {{-- Lesson Details --}}
    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-5 space-y-4">
        <h3 class="text-lg font-semibold text-gray-800">@lang('ms_lang.class_details'): </h3>

        <ul class="grid grid-cols-1 sm:grid-cols-2 text-base text-gray-700">
            <li class="border-b">
                <div class="flex justify-between py-2">
                    <strong>@lang('ms_lang.subject'): </strong>
                    {{ $record->subject->name ?? '-' }}
                </div>
            </li>
            <li class="border-b">
                <div class="flex justify-between py-2">
                    <strong>@lang('ms_lang.date')</strong>
                    {{ \Carbon\Carbon::parse($record->class_start_time)->translatedFormat('F j, Y') }}
                </div>
            </li>
            <li class="border-b">
                <div class="flex justify-between py-2">

                    <strong>@lang('ms_lang.time')</strong>
                    {{ \Carbon\Carbon::parse($record->class_end_time)->translatedFormat('h:i A') }}
                </div>
            </li>
            <li class="border-b">
                <div class="flex justify-between py-2">
                    <strong>@lang('ms_lang.duration')</strong>
                    {{ $record->duration_minutes }} {{ App::isLocale('ar') ? 'دقيقة' : 'min' }}
                </div>
            </li>
            <li class="">
                <div class="flex flex-col py-2">
                    <strong>@lang('ms_lang.the_question')</strong>
                    {{ collect(json_decode($enrollment->notes))->first() }}
                </div>
            </li>
        </ul>
    </div>

    {{-- Footer Buttons --}}
    <div class="flex flex-col sm:justify-between items-center gap-4 pt-2">
        <div class="text-3xl font-semibold text-gray-900 flex items-center gap-2">
            {{ $record->price_per_student }}
            <span class="text-gray-700 text-sm">
                <img src="{{ asset('uploads/Saudi_Riyal_Symbol-1.png') }}" style="width: 28px; height: 28px;"
                    class="inline">
            </span>
        </div>

        <div class="flex items-center gap-3 w-full">
            @if (now() > parseDate($record->class_start_time)?->addMinutes($record->duration_minutes))
                <x-filament::button color="primary" class="w-full" disabled>
                    @lang('ms_lang.class_ended')
                </x-filament::button>
            @elseif (now() < parseDate($record->class_start_time)?->subMinutes($record->duration_minutes + 15))
                <x-filament::button color="primary" class="w-full" disabled>
                    @lang('ms_lang.waiting_class')
                </x-filament::button>
            @else
                <x-filament::button tag="a" href="{{ $record->moderator_link . '/' . $record->teacher_id }}"
                    color="primary" class="w-full" disabled>
                    @lang('ms_lang.join_session')
                </x-filament::button>
            @endif
        </div>
    </div>
</div>
