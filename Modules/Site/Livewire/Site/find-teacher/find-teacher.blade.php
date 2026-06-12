<div>

    @section('title')
        {{ __('ms_lang.teacher_selection') }}
    @endsection



    <div class="cta-search-section" style="background: linear-gradient(360deg, #7e58ae 5.17%, #cbafff 100%);">
        <div class="container">
            <div class="text-center mb-4">

                <h5>{{ __('ms_lang.teacher_selection') }}</h5>

                <div class="po-search">
                    <input type="search" class="form-control w-100 mx-auto" wire:model.live.debounce.300ms="search"
                        placeholder="{{ __('ms_lang.search_placeholder') }}" />
                    <button><i class="fal fa-search"></i></button>
                </div>
            </div>
        </div>
    </div>

    <div class="class-group-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <style>
                        .accordion-button:not(.collapsed) {
                            background-color: #ddd;
                        }
                    </style>
                    <div class="popup-side-filter">
                        <span class="open-sidebar-filter no-desk">
                            {{ __('ms_lang.sort_results') }}
                            <i class="fal fa-bars"></i>
                        </span>

                        <div class="sidebar-filter">
                            <span class="close-sidebar-filter no-desk">
                                <i class="fal fa-times"></i>
                            </span>




                            <div class="ss-accordion" id="filtersAccordion">
                                <!-- الفلتر 1: التخصص -->
                                <div class="ss-accordion-item">
                                    <h2 class="ss-accordion-header" id="headingMajor">
                                        <button class="ss-accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseMajor">
                                            {{ __('ms_lang.specialization') }}
                                        </button>
                                    </h2>
                                    <div id="collapseMajor" wire:ignore.self class="ss-accordion-collapse collapse"
                                        data-bs-parent="#filtersAccordion">
                                        <div class="ss-accordion-body">


                                            @if (count($subjects) > 0)
                                                @foreach ($subjects as $subject)
                                                    <div class="single-checkbox-filter mt--20">
                                                        <div class="check-box">
                                                            <input type="checkbox" value="{{ $subject->id }}"
                                                                wire:model.live="subjectFilter"
                                                                id="subject-{{ $subject->id }}" />
                                                            <label for="subject-{{ $subject->id }}">
                                                                <span>{{ $subject->name }}</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif



                                        </div>
                                    </div>
                                </div>

                                <!-- الفلتر 2: الصف -->
                                <div class="ss-accordion-item">
                                    <h2 class="ss-accordion-header" id="headingGrade">
                                        <button class="ss-accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseGrade">
                                            {{ __('ms_lang.stages') }}
                                        </button>
                                    </h2>
                                    <div id="collapseGrade" wire:ignore.self class="ss-accordion-collapse collapse"
                                        data-bs-parent="#filtersAccordion">
                                        <div class="ss-accordion-body">


                                            @if (count($stages) > 0)
                                                @foreach ($stages as $stage)
                                                    <div class="single-checkbox-filter mt--20">
                                                        <div class="check-box">
                                                            <input type="checkbox" value="{{ $stage->id }}"
                                                                wire:model.live="stageFilter"
                                                                id="stage-{{ $stage->id }}" />
                                                            <label for="stage-{{ $stage->id }}">
                                                                <span>{{ $stage->name }}</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif




                                        </div>
                                    </div>
                                </div>

                                <!-- الفلتر 3: اللغة -->
                                <div class="ss-accordion-item">
                                    <h2 class="ss-accordion-header" id="headingLanguage">
                                        <button class="ss-accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseLanguage">
                                            {{ __('ms_lang.Subjects') }}
                                        </button>
                                    </h2>
                                    <div id="collapseLanguage" wire:ignore.self class="ss-accordion-collapse collapse"
                                        data-bs-parent="#filtersAccordion">
                                        <div class="ss-accordion-body">



                                            @if (count($subjects) > 0)
                                                @foreach ($subjects as $subject)
                                                    <div class="single-checkbox-filter mt--20">
                                                        <div class="check-box">
                                                            <input type="checkbox" value="{{ $subject->id }}"
                                                                wire:model.live="subjectFilter"
                                                                id="subject-{{ $subject->id }}" />
                                                            <label for="subject-{{ $subject->id }}">
                                                                <span>{{ $subject->name }}</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif

                                        </div>
                                    </div>
                                </div>

                                <!-- الفلتر 4: التحدث -->
                                <div class="ss-accordion-item">
                                    <h2 class="ss-accordion-header" id="headingSpeaking">
                                        <button class="ss-accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseSpeaking">
                                            {{ __('ms_lang.teacher_talks') }}
                                        </button>
                                    </h2>
                                    <div id="collapseSpeaking" wire:ignore.self class="ss-accordion-collapse collapse"
                                        data-bs-parent="#filtersAccordion">
                                        <div class="ss-accordion-body">


                                            @if (count($countries) > 0)
                                                @foreach ($countries as $index => $lang)
                                                    <div class="single-checkbox-filter mt--20">
                                                        <div class="check-box">
                                                            <input type="checkbox" value="{{ $lang->id }}"
                                                                wire:model.live="langFilter"
                                                                id="lang-{{ $lang->id ?? $index }}" />
                                                            <label for="lang-{{ $lang->id ?? $index }}">
                                                                <span>{{ ($lang->lang ?? '') . ' - ' . ($lang->name ?? '') }}</span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif


                                        </div>
                                    </div>
                                </div>

                                <!-- الفلتر 5: السعر -->
                                <div class="ss-accordion-item">
                                    <h2 class="ss-accordion-header" id="headingPrice">
                                        <button class="ss-accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapsePrice">
                                            {{ __('ms_lang.Price') }}
                                        </button>
                                    </h2>
                                    <div id="collapsePrice" class="ss-accordion-collapse collapse"
                                        data-bs-parent="#filtersAccordion">
                                        <div class="ss-accordion-body">
                                            <section class="range-slider" id="facet-price-range-slider"
                                                data-options='{"output":{"prefix":""},"maxSymbol":""}'>
                                                <input name="range-1" value="10" min="10" max="10000"
                                                    step="1" type="range" />

                                                <input name="range-2" value="10000" min="0" max="10000"
                                                    step="1" type="range" />
                                            </section>
                                        </div>
                                    </div>
                                </div>

                                <!-- الفلتر 6: التقييم -->
                                <div class="ss-accordion-item">
                                    <h2 class="ss-accordion-header" id="headingRating">
                                        <button class="ss-accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseRating">
                                            {{ __('ms_lang.Rating') }}
                                        </button>
                                    </h2>


                                    <div id="collapseRating" wire:ignore.self class="ss-accordion-collapse collapse"
                                        data-bs-parent="#filtersAccordion">
                                        <div class="ss-accordion-body">
                                            <div class="rating-group mt-4">
                                                {{-- ======================= --}}
                                                <style>
                                                    .rating-group {
                                                        display: inline-flex;
                                                        flex-direction: row-reverse;
                                                        justify-content: flex-start;
                                                    }

                                                    .rating__icon {
                                                        font-size: 1.5rem;
                                                        color: #ccc;
                                                        /* Gray by default */
                                                        cursor: pointer;
                                                        transition: color 0.2s;
                                                    }

                                                    .rating__input {
                                                        display: none;
                                                    }

                                                    /* Color stars to the right of the checked input (which is reversed visually) */
                                                    .rating__input:checked~label .rating__icon,
                                                    .rating__input:checked+label .rating__icon {
                                                        color: gold;
                                                    }

                                                    /* Also color stars BEFORE the checked star to fill correctly */
                                                    .rating__input:checked~label~label .rating__icon {
                                                        color: gold;
                                                    }
                                                </style>


                                                <div class="rating-group mt-4">
                                                    {{-- Clear option --}}
                                                    <input wire:model.live="ratingFilter"
                                                        class="rating__input rating__input--none" name="ratingFilter"
                                                        id="rating-none" value="" type="radio" checked />
                                                    <label class="rating__label" for="rating-none"
                                                        title="All Ratings">
                                                        <i class="rating__icon fa fa-ban text-danger"></i>
                                                    </label>

                                                    {{-- 5 to 1 stars --}}
                                                    @for ($i = 5; $i >= 1; $i--)
                                                        <input wire:model.live="ratingFilter" class="rating__input"
                                                            name="ratingFilter" id="rating-{{ $i }}"
                                                            value="{{ $i }}" type="radio" />
                                                        <label class="rating__label"
                                                            for="rating-{{ $i }}">
                                                            <i class="rating__icon fa fa-star"></i>
                                                        </label>
                                                    @endfor
                                                </div>


                                                {{-- ====================== --}}
                                            </div>
                                        </div>
                                    </div>




                                </div>
                            </div>





                        </div>
                    </div>
                </div>





                <div class="col-md-9">


                    @if (count($teachers) > 0)
                        @foreach ($teachers as $teacher)
                            <div class="caders teacher-cardd">
                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="single-instructor-area-details">
                                            <div class="teat-thum-bio">
                                                <a href="{{ route('teacher-details', base64_encode($teacher->id)) }}"
                                                    class="thumbnail">
                                                    <img src="{{ img_chk_exist($teacher->img) }}" alt="instructor" />
                                                </a>
                                                <div class="te-hour-price text-center">

                                                    {{ $this->getTeacherPrice($teacher->id) }}

                                                    <i class="sicon-sar"></i>
                                                </div>

                                                <a href="#" class="rts-btn w-100 mb-3">
                                                    {{ __('ms_lang.reserve_seat') }}
                                                </a>

                                                <a href="#" class="rts-btn text-dark w-100 btn-border">
                                                    {{ __('ms_lang.talk_to_teacher') }}</a>
                                                </a>

                                            </div>

                                            <div class="inner-instrustor-area">
                                                <div class="d-flex gap-3">

                                                    <a
                                                        href="{{ route('teacher-details', base64_encode($teacher->id)) }}">
                                                        <h5 class="title">{{ $teacher->name ?? '' }}</h5>
                                                    </a>

                                                    <div class="stars-area">
                                                        <i class="fa-solid fa-star"></i>
                                                        <span>
                                                            {{ $teacher->user_average_rating ?? '0' }}
                                                            ({{ $teacher->user_rating_count ?? '0' }})
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="stars-area-wrapper">
                                                    <div class="users-area">
                                                        <i class="fal fa-graduation-cap"></i>
                                                        <span>
                                                            {{ count($teacher->uniqueLearners) ?? '0' }}
                                                            {{ app()->getLocale() == 'ar' ? 'طالب' : 'learner' }}
                                                        </span>
                                                    </div>
                                                    <div class="users-area">
                                                        <i class="fal fa-graduation-cap"></i>
                                                        <span>
                                                            {{ $teacher->classes->count() ?? '0' }}
                                                            {{ app()->getLocale() == 'ar' ? 'الجلسات' : 'lessons' }}
                                                        </span>
                                                    </div>
                                                    <div class="users-area">
                                                        <i class="fal fa-graduation-cap"></i>
                                                        <span>@lang('ms_lang.courses'):
                                                            {{ $teacher->courses->count() }}</span>
                                                    </div>
                                                </div>

                                                <div class="btns-flx va-fave">
                                                    <a href="" wire:click.prevent="addToMyFavourite({{ $teacher?->id }})"
                                                       class="text-dark">

                                            @if($teacher->favoritedByStudents?->contains('id', auth()->id()))
                                                <i class="fas fa-heart text-danger" ></i>
                                            @else
                                                <i class="far fa-heart"></i>
                                            @endif
                                                    </a>



                                                    <a href="javascript:void(0)" class="text-dark"><i
                                                            class="fal fa-paper-plane"></i></a>
                                                    <a href="javascript:void(0)" class="text-dark"><i
                                                            class="fal fa-clapperboard-play"></i></a>
                                                </div>

                                                @php
                                                    $data = $data = getUserCurriculumData($teacher?->id);
                                                @endphp

                                                <div class="hour-instrustor-area">

                                                    @if (count($data['subjects']) > 0)
                                                        <p>
                                                            <strong>
                                                                {{ app()->getLocale() == 'ar' ? 'يعلم:' : 'Teaches:' }}
                                                            </strong>

                                                            @php
                                                                foreach ($data['subjects'] as $subject) {
                                                                    echo $subject->name . ', ';
                                                                }
                                                            @endphp
                                                        </p>
                                                    @endif


                                                    @if (count($data['langs']) > 0)
                                                        <p>
                                                            <strong>
                                                                {{ app()->getLocale() == 'ar' ? 'يتحدث:' : 'Talks:' }}
                                                            </strong>
                                                            @php
                                                                foreach ($data['langs'] as $lang) {
                                                                    echo $lang->name . '-' . $lang->lang . ', ';
                                                                }

                                                            @endphp
                                                        </p>
                                                    @endif



                                                    @if (isset($teacher->bio))
                                                        <p>
                                                            <strong>
                                                                {{ app()->getLocale() == 'ar' ? 'عن:' : 'About:' }}
                                                            </strong>
                                                            {!! $teacher->bio ?? '' !!}
                                                        </p>
                                                    @endif




                                                </div>
                                            </div>
                                        </div>
                                    </div>










                                    <div class="col-md-5" style="direction: ltr">

                                        <div>

                                            <div class="col p-2">
                                                <a href="javascript:void(0)"
                                                    class="mt-3 text-center w-100 d-block text-primary">

                                                    {{ __('ms_lang.show_available_times') }}
                                                </a>
                                            </div>



                                            <div class="row">
                                                <!-- Time Selection -->


                                                <div class="col-md-4 p-2">
                                                    <span class="mb-3">{{ __('ms_lang.time') }}</span>

                                                    {{-- @php
                                                        $availableTimes = $this->getAvailableTimes($teacher->id);
                                                    @endphp




                                                    <div class="time-slots">
                                                        @if (count($availableTimes) > 0)
                                                            @foreach ($availableTimes as $time)
                                                                <div class="p-0 m-0  time-slot {{ $selectedTime === $time['time'] ? 'selected' : '' }}"
                                                                    wire:click="selectTime('{{ $time['time'] }}', {{ $time['id'] }})">
                                                                    {{ $time['time'] }} مساء
                                                                </div>
                                                            @endforeach
                                                        @else
                                                            <div class="p-0 m-0  time-slot">
                                                                {{ __('ms_lang.no_available_times') }}
                                                            </div>
                                                        @endif
                                                    </div> --}}

        {{-- ============================================================================ --}}

        <div class="time-slots" style="overflow-y: auto; max-height: 300px; scrollbar-width: thin;">
            @if(count($this->getRemainingAvailableSlots($teacher->id)) > 0)
            @foreach($this->getRemainingAvailableSlots($teacher->id) as $time)
                <div class="p-0 m-0  time-slot {{ $selectedTime === $time['time']? 'selected' : '' }}"
                    wire:click="selectTime('{{ $time['time'] }}', {{ $time['id'] }})">
                    {{ $time['time']}}
                  {{ intval(Str::before($time['time'], ':')) < 12 ? 'صباحًا' : 'مساءً' }}

                  </div>
            @endforeach
            @else
                <div class="p-0 m-0  time-slot">
                    {{__('ms_lang.no_available_times')}}
                </div>
            @endif
        </div>


     {{-- ============================================================================= --}}

                                                    @if ($btn)
                                                        <a href="javascript:void(0)"
                                                            class="rts-btn w-100 text-center mt-2 d-flex align-items-center justify-content-center"
                                                            wire:click="bookLesson" wire:loading.attr="disabled"
                                                            wire:target="bookLesson">

                                                            <span wire:loading.remove wire:target="bookLesson">
                                                                اكمل
                                                            </span>

                                                            <span wire:loading wire:target="bookLesson">
                                                                <div class="spinner-border spinner-border-sm me-2"
                                                                    role="status"></div>
                                                                جاري المعالجة...
                                                            </span>
                                                        </a>
                                                    @endif


                                                </div>




                                                <!-- Calendar -->
                                                <div class="col-md-8">
                                                    <div class="calendar-container">
                                                        <!-- Calendar Header -->
                                                        <div class="calendar-header">
                                                            <button wire:click="previousMonth"
                                                                class="btn btn-link">&lt;</button>
                                                            <span class="mb-0">{{ $monthName }}</span>
                                                            <button wire:click="nextMonth"
                                                                class="btn btn-link">&gt;</button>
                                                        </div>

                                                        <!-- Days of Week -->
                                                        <div class="calendar-weekdays">
                                                            <div class="weekday">Su</div>
                                                            <div class="weekday">Mo</div>
                                                            <div class="weekday">Tu</div>
                                                            <div class="weekday">We</div>
                                                            <div class="weekday">Th</div>
                                                            <div class="weekday">Fr</div>
                                                            <div class="weekday">Sa</div>
                                                        </div>

                                                        <!-- Calendar Days -->
                                                        <div class="calendar-days">
                                                            @php
                                                                $weeks = $this->getCalendarDays($teacher->id);
                                                            @endphp
                                                            @foreach ($weeks as $week)
                                                                @foreach ($week as $day)
                                                                    <div class="calendar-day
                                                                        {{ !$day['isCurrentMonth'] ? 'other-month' : '' }}
                                                                        {{ $day['isPast'] ? 'past-day' : '' }}
                                                                        {{-- {{ $selectedDate === $day['date'] ? 'selected' : '' }}
                                                                        {{ in_array($day['date'], $this->getAvailableDates($teacher->id)) ? 'available' : '' }}" --}}
                                                                        @if ($selectedDate === $day['date'])
                                                                            selected
                                                                        @elseif (in_array($day['date'], $availableDates))
                                                                            available
                                                                        @endif"
                                                                        wire:click="selectDate('{{ $day['date'] }}', '{{ $teacher->id }}')"
                                                                        {{ $day['isPast'] ? 'style=pointer-events:none' : '' }}>
                                                                        {{ $day['day'] }}


                                                                    </div>
                                                                @endforeach
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <!-- Selected Values -->
                                            @if ($selectedDate || $selectedTime)
                                                <div class="mt-4 p-3 bg-light rounded col-12">
                                                    <strong>@lang('ms_lang.selected')
                                                    </strong>
                                                    @lang('ms_lang.date'): {{ $selectedDate }}
                                                </div>
                                            @endif

    <style>
        .calendar-layout {
            display: flex;
            gap: 20px;
            max-width: 100%;
            flex-wrap: wrap;
        }

        .time-section {
            flex: 0 0 180px;
            min-width: 180px;
        }

.calendar-section {
    flex: 1;
    min-width: 200px;
}

        .time-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }

        .time-slots {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 15px;
        }

        .time-slot {
            padding: 12px 16px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
            background: white;
            font-size: 14px;
            font-weight: 500;
        }

        .time-slot:hover {
            border-color: #6f42c1;
            background-color: #f8f9fa;
        }

        .time-slot.selected {
            border-color: #6f42c1;
            background-color: #6f42c1;
            color: white;
        }

        .no-times {
            color: #999;
            font-size: 14px;
            text-align: center;
            padding: 20px 0;
        }

        .complete-btn {
            display: block;
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            text-decoration: none;
            text-align: center;
            border-radius: 8px;
            font-weight: 500;
            transition: background 0.2s ease;
        }

        .complete-btn:hover {
            background: #0056b3;
            color: white;
        }

        .calendar-container {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            width: 100%;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .nav-btn {
            width: 36px;
            height: 36px;
            border: none;
            background: #f8f9fa;
            border-radius: 50%;
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .nav-btn:hover {
            background: #e9ecef;
        }

        .month-name {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .calendar-weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
            margin-bottom: 12px;
        }

        .weekday {
            text-align: center;
            font-weight: 600;
            color: #666;
            padding: 8px 0;
            font-size: 13px;
        }

        .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
        }

        .calendar-day {
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.2s ease;
            font-weight: 500;
            font-size: 14px;
            position: relative;
        }

        .calendar-day:hover:not(.past-day):not([style*="pointer-events"]) {
            background-color: #806969;
            color: white;
        }

        .calendar-day.other-month {
            color: #ccc;
        }

        .calendar-day.past-day {
            color: #ddd;
            cursor: not-allowed;
        }

        .calendar-day.selected {
            background-color: #6f42c1;
            color: white;
        }

        .calendar-day.available {
            background-color:#73b2f5;
            color: white;
        }

        .calendar-day.available:hover {
            background-color: #5a2d91;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .calendar-layout {
                flex-direction: column;
                gap: 15px;
            }

            .time-section {
                flex: none;
                min-width: auto;
            }

            .time-slots {
                flex-direction: row;
                flex-wrap: wrap;
                gap: 8px;
            }

            .time-slot {
                flex: 1;
                min-width: calc(50% - 4px);
            }

            .calendar-container {
                padding: 15px;
            }

            .calendar-days {
                gap: 2px;
            }

            .calendar-day {
                font-size: 13px;
            }
        }

        @media (max-width: 480px) {
            .time-slot {
                min-width: 100%;
            }

            .calendar-container {
                padding: 10px;
            }

            .weekday {
                font-size: 12px;
                padding: 6px 0;
            }

            .calendar-day {
                font-size: 12px;
            }


            .calendar-day.available {
    border: 1px solid #3b82f6;
    background-color: transparent; /* just a border */
    color: #333;
}

/* Put this AFTER available */
.calendar-day.selected {
    background-color: #3b82f6; /* blue highlight */
    color: white;
    border-color: #2563eb;
}

/* (optional) for available + selected combined */
.calendar-day.available.selected {
    background-color: #3b82f6 !important;
    color: white !important;
    border-color: #2563eb !important;
}






        }
    </style>



                                        </div>




                                        {{-- ============================================================================================ --}}


                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif




                    {{ $teachers->links('components.layouts.pagination') }}




                </div>
            </div>
        </div>
    </div>



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('livewire:init', () => {
    Livewire.on('addtofavourite', (data) => {
  const Toast = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 4000,
  timerProgressBar: true,
  didOpen: (toast) => {
    toast.onmouseenter = Swal.stopTimer;
    toast.onmouseleave = Swal.resumeTimer;
  }
});


 Toast.fire({
            icon: data[0].icon ?? 'success',
            title: data[0].title ?? '',
            text: data[0].text ?? ''
        });

    });
});
</script>







</div>
@push('scripts')
    <script>
        Livewire.on('refreshDatepicker', function(date) {
            $('#datetimepicker').data("DateTimePicker").date(date);
        });

        document.addEventListener("livewire:load", function() {
            $('#datetimepicker').datetimepicker({
                format: 'Y-m-d',
                useCurrent: false
            });

            $('#datetimepicker').on("dp.change", function(e) {
                let date = e.date ? e.date.format('Y-m-d') : '';
                @this.set('start_date', date);
            });
        });
    </script>
    <script>
        var input = document.querySelector("#phone");
        window.intlTelInput(input, {
            separateDialCode: true,
            utilsScript: "js/utils.js",
        });
    </script>
    <script src="{{ asset('auth/assets/js/rtl-range.js') }}"></script>
    <script src="https://code.jquery.com/jquery-2.1.1.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.9.0/moment-with-locales.js"></script>
    <script
        src="https://cdn.rawgit.com/Eonasdan/bootstrap-datetimepicker/e8bddc60e73c1ec2475f827be36e1957af72e2ea/src/js/bootstrap-datetimepicker.js">
    </script>

    <script>
        $(function() {
            $("#datetimepicker").datetimepicker({
                inline: true,
                sideBySide: true,
                format: "DD-MM-YYYY",
            });
            var cont = 0;
            $(".form-group").on("dp.show", function(e) {
                $("td.day").on("click", function(e) {
                    $("#response").text("day clicked " + cont);
                });
                ++cont;
                return true;
            });
        });

        $("#datetimepicker").on("dp.show", function(e) {
            highlight();
        });
        $("#datetimepicker").on("dp.update", function(e) {
            highlight();
        });
        $("#datetimepicker").on("dp.change", function(e) {
            highlight();
        });

        function highlight() {
            var today = new Date();
            var dateToHilight = ["10/18/2020", "10/20/2020", "10/05/2020"];
            var array = $("#datetimepicker").find(".day").toArray();
            for (var i = 0; i < array.length; i++) {
                var date = array[i].getAttribute("data-day");
                if (dateToHilight.indexOf(date) > -1) {
                    array[i].style.background = "#000";
                    array[i].style.color = "#fff";
                    array[i].style.fontWeight = "bold";
                }
            }
        }
    </script>
@endpush
