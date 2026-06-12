
<div class="flex items-center justify-between p-4 gap-3 ">
    <div class="flex items-center gap-3 w-1/5" style="width: 20%;">

        <div>
            @if ($record->type != 'package')
                @php
                    $start = \Carbon\Carbon::parse($record->class_start_time);
                    $end = $start->copy()->addMinutes($record->duration_minutes ?? 60);
                @endphp

                <div class="text-sm text-gray-500">
                    {{ $start->translatedFormat('F j, Y') }}
                </div>
                <div class="font-semibold">
                    {{ $start->format('H:i') }} - {{ $end->format('H:i') }}
                </div>
            @else
                @php
                    $startDate = \Carbon\Carbon::parse($record->start_date);
                    $endDate = \Carbon\Carbon::parse($record->end_date);
                    $time = \Carbon\Carbon::parse($record->schedule_time)->format('H:i');

                    $days = is_array($record->schedule_days)
                        ? $record->schedule_days
                        : json_decode($record->schedule_days, true);

                    $daysMap = [
                        'sun' => 'الأحد',
                        'mon' => 'الإثنين',
                        'tue' => 'الثلاثاء',
                        'wed' => 'الأربعاء',
                        'thu' => 'الخميس',
                        'fri' => 'الجمعة',
                        'sat' => 'السبت',
                    ];
                    $daysArabic = collect($days)->map(fn($d) => $daysMap[$d] ?? $d)->implode('، ');
                @endphp

                <div class="text-sm text-gray-500">
                    {{ $startDate->translatedFormat('F j, Y') }} - {{ $endDate->translatedFormat('F j, Y') }}
                </div>
                <div class="font-semibold">
                    الأيام: {{ $daysArabic }}
                    <br>
                    الساعة: {{ $time }}
                </div>
            @endif
        </div>

    </div>

    <div class="text-right w-2/5" style="width: 50%;">
        <div>
            @php
                $title = $record->title;

                if (is_string($title) && str_starts_with($title, '{')) {
                    $decoded = json_decode($title, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $locale = app()->getLocale();
                        $title = $decoded[$locale] ?? ($decoded['en'] ?? reset($decoded));
                    }
                }
            @endphp

            <div class="font-bold text-xl text-gray-800">
                {{ $title }}
            </div>


            <div class="flex gap-2 text-xs mt-3">
                <span class="px-2 py-1 rounded-md text-sm"
                    style="background-color: #c8e1ffff; color: #8a79eaff;">{{ @$record->subject->name }}</span>
                <span class="px-2 py-1 rounded-md text-sm"
                    style="background-color: #c8e1ffff; color: #8a79eaff;">{{ $record->duration_minutes }} دقيقة</span>
                <span class="px-2 py-1 rounded-md text-sm" style="background-color: #c8e1ffff; color: #8a79eaff;">
                    @if ($record->type == 'package')
                        @lang('ms_lang.course')
                    @elseif($record->type == 'class')
                        @lang('ms_lang.teacher_group')
                    @else
                        @lang('ms_lang.private_lesson')
                    @endif
                </span>
            </div>

            <div class="flex gap-2 mt-1">
                <span class="flex items-center gap-1 px-2 py-1 text-black text-xs rounded-md">
                    <!-- أيقونة الملف مع دبوس -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-3-3v6m6 2V6a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2h6l3-3z" />
                    </svg>
                    @if ($record->type != 'package')
                        1 @lang('ms_lang.lesson_plan')
                    @else
                        {{ optional($record->lessonPlan)->count() ?? 0 }} @lang('ms_lang.lesson_plan')
                    @endif
                </span>

                <span class="flex items-center gap-1 px-2 py-1 text-black text-xs rounded-md">
                    <!-- أيقونة الملف مع دبوس -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-3-3v6m6 2V6a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2h6l3-3z" />
                    </svg>
                    اختبار 1
                </span>

            </div>
        </div>
    </div>


    <div class="text-center w-1/5" style="width: 15%;">


        <div class="flex items-center gap-1">
            <img src="{{ img_chk_exist($record->teacher->img) }}" class="w-10 h-10 border border-gray-200 rounded-xl"
                alt="">
            <div class="text-right">
                <div class="font-semibold"> {{ @$record->teacher->name }}</div>
                <div class="font-semibold"> {{ @$record->teacher->country->name }} </div>
            </div>
        </div>



    </div>


    <div class="text-right w-1/5" style="width: 15%;">
        <div class="flex justify-end gap-2 mt-2">
            @if ($record->status == 'canceled')
                <span class="px-2 py-1 rounded-lg text-sm"
                    style="background-color: #f4d0ccff; color: #f14a28ff;">@lang('ms_lang.cancelled')</span>
            @else
                @if ($record->type == 'private')
                    <x-filament::modal id="class_details_{{ $record->id }}" width="3xl">
                        <x-slot name="trigger">
                            <x-filament::button labelSrOnly icon="heroicon-o-eye" color="primary" outlined
                                class="w-14 h-14" tag="a">
                            </x-filament::button>
                        </x-slot>

                        {{-- Modal Content --}}
                        <div class="space-y-4">
                            <div class="flex items-center justify-between border-b border-gray-200 pb-3 mb-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ asset('images/info.png') }}" alt="Info" class="w-10 h-10">
                                    <h2 class="text-lg font-bold text-gray-800">@lang('ms_lang.class_details')</h2>
                                </div>

                                {{-- X / Close button --}}
                                <button type="button" class="text-gray-500 hover:text-gray-700"
                                    wire:click="$dispatch('close-modal', { id: 'customModal' })">
                                    <x-heroicon-o-x-mark class="w-5 h-5" />
                                </button>
                            </div>
                            {{-- Teacher Card --}}
                            <div
                                class="bg-white border border-purple-100 rounded-2xl p-5 flex flex-col sm:items-start sm:space-x-5">
                                {{-- Profile Image --}}
                                <div class="w-full flex gap-3">
                                    <img src="{{ img_chk_exist($record->teacher->img) }}" alt="Teacher photo"
                                        class="w-24 h-24 rounded-md object-cover mx-auto sm:mx-0 shadow-sm" />

                                    {{-- Info --}}
                                    <div class="flex-1 space-y-1">

                                        <h2 class="text-lg font-semibold text-gray-900">
                                            {{ $record->teacher->name . ' ' . $record->teacher->lname }}
                                        </h2>

                                        <div class="flex items-center space-x-1 rtl:space-x-reverse">
                                            <x-filament::icon icon="heroicon-s-star" class="w-5 h-5 text-yellow-400" />
                                            <span
                                                class="font-medium text-gray-800">{{ $record->teacher->user_average_rating ?: '0.00' }}</span>
                                            <span
                                                class="text-base text-gray-500">({{ $record->teacher->userRates?->count() ?: 0 }})</span>
                                        </div>

                                        <div class="text-base text-gray-700">
                                            <strong>@lang('ms_lang.teaches'):</strong>
                                            {{ $record->teacher->curriculumSubjects->pluck('subject.name')->implode(', ') }}
                                        </div>

                                        <div class="text-base text-gray-700">
                                            <strong>@lang('ms_lang.speaks'): </strong>
                                            {{ $record->teacher->langs->pluck('lang')->implode(', ') }}
                                        </div>

                                    </div>
                                </div>

                                <div class="mt-3">
                                    <h2 class="text-lg font-semibold text-gray-800">@lang('ms_lang.about')
                                        {{ $record->teacher->name . ' ' . $record->teacher->lname }}: </h2>
                                    <p class="text-sm text-gray-600 leading-relaxed">
                                        {{ strip_tags($record->teacher->bio) }}
                                    </p>
                                </div>
                            </div>

                            {{-- Lesson Details --}}
                            <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-5 space-y-4">
                                <h3 class="text-lg font-semibold text-gray-800">@lang('ms_lang.class_details')</h3>

                                <ul class="grid grid-cols-1 sm:grid-cols-2 text-base text-gray-700">
                                    <li class="border-b">
                                        <div class="flex justify-between py-2">
                                            <strong>@lang('ms_lang.subject'):</strong>
                                            {{ $record->subject->name ?? '-' }}
                                        </div>
                                    </li>
                                    <li class="border-b">
                                        <div class="flex justify-between py-2">
                                            <strong>@lang('ms_lang.start_date')</strong>
                                            {{ \Carbon\Carbon::parse($record->class_start_time)->translatedFormat('F j, Y') }}
                                        </div>
                                    </li>
                                    <li class="border-b">
                                        <div class="flex justify-between py-2">

                                            <strong>@lang('ms_lang.end_date')</strong>
                                            {{ \Carbon\Carbon::parse($record->class_end_time)->translatedFormat('F j, Y') }}
                                        </div>
                                    </li>
                                    <li class="border-b">
                                        <div class="flex justify-between py-2">
                                            <strong>@lang('ms_lang.duration')</strong>
                                            {{ $record->duration_minutes }} @lang('ms_lang.minute')
                                        </div>
                                    </li>
                                </ul>
                            </div>

                            {{-- Footer Buttons --}}
                            <div class="flex flex-col sm:justify-between items-center gap-4 pt-2">
                                <div class="text-3xl font-semibold text-gray-900 flex items-center gap-2">
                                    {{ $record->price_per_student }}
                                    <span class="text-gray-700 text-sm">
                                        <img src="{{ asset('uploads/Saudi_Riyal_Symbol-1.png') }}"
                                            style="width: 28px; height: 28px;" class="inline">
                                    </span>
                                </div>

                                <div class="flex items-center gap-3 w-full">
                                    @if (now() > parseDate($record->class_start_time)?->addMinutes($record->duration_minutes))
                                        <x-filament::button color="primary" class="w-full" disabled>
                                            @lang('ms_lang.class_ended')
                                        </x-filament::button>

                                        <x-filament::button color="primary" outlined class="w-full" disabled>
                                            @lang('ms_lang.edit_time')
                                        </x-filament::button>
                                    @elseif (now() < parseDate($record->class_start_time)?->subMinutes($record->duration_minutes + 15))
                                        <x-filament::button color="primary" class="w-full" disabled>
                                            @lang('ms_lang.waiting_class')
                                        </x-filament::button>

                                        <x-filament::button color="primary" outlined class="w-full">
                                            @lang('ms_lang.edit_time')
                                        </x-filament::button>
                                    @else
                                        <x-filament::button tag="a"
                                            href="{{ $record->student_link . '/' . $record->teacher_id }}"
                                            color="primary" class="w-full" disabled>
                                            @lang('ms_lang.join_session')
                                        </x-filament::button>

                                        <x-filament::button color="primary" outlined class="w-full" disabled>
                                            @lang('ms_lang.edit_time')
                                        </x-filament::button>
                                    @endif
                                </div>

                                @if (now() < parseDate($record->class_start_time)->subMinutes(60))
                                    <x-filament::modal id="cancelConfirmation{{ $record->id }}" width="2xl">
                                        <x-slot name="trigger">
                                            <a class="text-base text-gray-400 underline hover:text-gray-600">
                                                @lang('ms_lang.cancel_class')
                                            </a>
                                        </x-slot>

                                        <div class="text-center space-y-4">
                                            {{-- Image --}}
                                            <img src="{{ asset('uploads/images/x-circle-red.png') }}" alt="Warning"
                                                class="mx-auto" style="width:128px; height: 128px;">

                                            {{-- Title --}}
                                            <h2 class="text-xl font-bold text-gray-800">
                                                @lang('ms_lang.are_you_sure_cancel_class')
                                            </h2>

                                        </div>

                                        <div class="flex justify-center gap-3">

                                            <x-filament::button color="danger"
                                                wire:click="cancelPrivateLesson({{ $record->id }})">
                                                @lang('ms_lang.confirm_cancelation')
                                            </x-filament::button>

                                            <x-filament::button color="gray"
                                                wire:click="$dispatch('close-modal', { id: 'cancelConfirmation{{ $record->id }}' })">
                                                @lang('ms_lang.close')
                                            </x-filament::button>

                                        </div>

                                    </x-filament::modal>
                                @endif
                            </div>
                        </div>
                    </x-filament::modal>
                @else
                    <x-filament::button tag="a" href="{{ route('class-details', $record->id) }}" labelSrOnly
                        icon="heroicon-o-eye" color="primary" outlined class="w-14 h-14" tag="a">
                    </x-filament::button>
                @endif


                {{-- <x-filament::button labelSrOnly icon="heroicon-o-cloud-arrow-up" color="primary" outlined
                    class="w-14 h-14" tag="a" href="#" target="_blank">
                </x-filament::button> --}}
            @endif

        </div>
    </div>
</div>
