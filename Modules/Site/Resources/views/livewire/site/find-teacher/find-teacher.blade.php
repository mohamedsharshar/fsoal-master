<div>
    <div>

        @section('title')
            {{ __('ms_lang.teacher_selection') }}
        @endsection

        <style>
            .time-slots {
                overflow-y: auto;
                max-height: 220px;
                margin-top: 50px;


                scrollbar-width: thin;
                scrollbar-color: lightblue transparent;
            }

            .time-slots::-webkit-scrollbar {
                width: 1px;
            }

            .time-slots::-webkit-scrollbar-track {
                background: transparent;
            }

            .time-slots::-webkit-scrollbar-thumb {
                background-color: lightblue;
                border-radius: 1px;
            }


            .time-slots::-webkit-scrollbar-thumb:hover {
                background-color: #66ccff;
            }
        </style>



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
                border-color: #000;
                background-color: #f8f9fa;
            }

            .time-slot.selected {
                border-color: #000;
                background-color: #000;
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
                padding: 10px;
                /* box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08); */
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
                color: #000;
            }

            .calendar-day:hover:not(.past-day):not([style*="pointer-events"]) {
                background-color: #806969;
                color: white;
            }

            .calendar-day.other-month {
                color: gray;
            }

            .calendar-day.past-day {
                color: gray;
                cursor: not-allowed;
            }

            .calendar-day.selected {
                background-color: #7A57D9;
                color: white;
            }

            .calendar-day.available {
                background-color: #ddd8f9;
                /* border: 1px solid #7A57D9; */
                /* border-color: #000; */
                color: #7A57D9;
            }

            .calendar-day.available-past {
                /* background-color:#2ccf65; */
                /* border: 1px solid #7A57D9;
                                        border-color: #000; */
                color: gray;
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
                    background-color: transparent;
                    /* just a border */
                    color: #333;
                }

                /* Put this AFTER available */
                .calendar-day.selected {
                    background-color: #3b82f6;
                    /* blue highlight */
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
                                                {{ __('ms_lang.curriculum') }}
                                            </button>
                                        </h2>
                                        <div id="collapseMajor" wire:ignore.self class="ss-accordion-collapse collapse"
                                            data-bs-parent="#filtersAccordion">
                                            <div class="ss-accordion-body">


                                                @if (count($curriculms) > 0)
                                                    @foreach ($curriculms as $curriculum)
                                                        <div class="single-checkbox-filter mt--20">
                                                            <div class="check-box">
                                                                <input type="checkbox" value="{{ $curriculum->id }}"
                                                                    wire:model.live="curriculumFilter"
                                                                    id="curriculum-{{ $curriculum->id }}" />
                                                                <label for="curriculum-{{ $curriculum->id }}">
                                                                    <span>{{ $curriculum->name }}</span>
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
                                                {{ __('ms_lang.stagesx') }}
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
                                                {{ __('ms_lang.subject') }}
                                            </button>
                                        </h2>
                                        <div id="collapseLanguage" wire:ignore.self
                                            class="ss-accordion-collapse collapse" data-bs-parent="#filtersAccordion">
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
                                        <div id="collapseSpeaking" wire:ignore.self
                                            class="ss-accordion-collapse collapse" data-bs-parent="#filtersAccordion">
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
                                        <div id="collapsePrice" wire:ignore class="ss-accordion-collapse collapse"
                                            data-bs-parent="#filtersAccordion">
                                            <div class="ss-accordion-body">
                                                <section class="range-slider" id="facet-price-range-slider"
                                                    data-options='{"output":{"prefix":""},"maxSymbol":""}'>
                                                    <input name="range-min" value="{{ $priceMin ?? 1 }}"
                                                        min="{{ $priceMin ?? 1 }}" max="{{ $priceMax ?? 200 }}"
                                                        wire:model.live="priceMin" step="1" type="range" />

                                                    <input name="range-max" value="{{ $priceMax ?? 200 }}"
                                                        min="{{ $priceMin ?? 1 }}" max="{{ $priceMax ?? 200 }}"
                                                        wire:model.live="priceMax" step="1" type="range" />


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


                                        <div id="collapseRating" wire:ignore.self
                                            class="ss-accordion-collapse collapse" data-bs-parent="#filtersAccordion">
                                            <div class="ss-accordion-body">
                                                <div class="rating-group mt-4">
                                                    {{-- ======================= --}}
                                                    {{-- {{ $ratingFilter }} --}}
                                                    <style>
                                                        .rating-group {
                                                            display: inline-flex;
                                                            flex-direction: row-reverse;
                                                            justify-content: flex-start;
                                                        }

                                                        .rating__icon {
                                                            font-size: 2, 5rem;
                                                            color: blue;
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
                                                            class="rating__input rating__input--none"
                                                            name="ratingFilter" id="rating-none" value=""
                                                            type="radio" checked />
                                                        <label class="rating__label" for="rating-none"
                                                            title="All Ratings">
                                                            <i class="rating__icon fa fa-ban text-danger"></i>
                                                        </label>

                                                        {{-- 5 to 1 stars --}}
                                                        @for ($i = 5; $i >= 1; $i--)
                                                            <input wire:model.live="ratingFilter"
                                                                class="rating__input" name="ratingFilter"
                                                                id="rating-{{ $i }}"
                                                                value="{{ $i }}" type="radio" />
                                                            <label class="rating__label"
                                                                for="rating-{{ $i }}">
                                                                <i
                                                                    class=" @if ($ratingFilter >= $i) rating__icon @endif  fa fa-star"></i>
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
                                <div class="caders teacher-cardd" wire:key="teacher-{{ $teacher->id }}">
                                    <div class="row">
                                        <div class="col-md-7">
                                            <div class="single-instructor-area-details">
                                                <div class="teat-thum-bio">
                                                    <a href="{{ route('teacher-details', base64_encode($teacher->id)) }}"
                                                        class="thumbnail">
                                                        <img src="{{ img_chk_exist($teacher->img) }}"
                                                            alt="instructor" />
                                                    </a>
                                                    {{-- <div class="te-hour-price text-center"> --}}
                                                    <div class="d-flex justify-content-center"
                                                        style="font-size:16px;color: #000; gap: 5px; align-items: center;">
                                                        <span>{{ $this->getTeacherPricemax_min($teacher->id) }}</span>
                                                        <img src="{{ asset('flags/SAR.png') }}" alt="SAR"
                                                            style="width: 20px; height: 20px;">
                                                    </div>






                                                    {{-- =========================================== --}}
                                                    {{-- <a href="javascript:void(0)"
                    class="rts-btn w-100 mb-3 text-center mt-2 d-flex align-items-center justify-content-center"
                    wire:click="modalbookLesson" wire:loading.attr="disabled" wire:target="modalbookLesson">

                    <span wire:loading.remove wire:target="modalbookLesson">
                        {{ __('ms_lang.reserve_seat') }}
                                        </span>

                                        <span wire:loading wire:target="modalbookLesson">
                                            <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                                            {{ __('ms_lang.loading') }}
                                        </span>
                                        </a> --}}



                                                    {{-- @foreach ($teachers as $teacher) --}}
                                                    <a href="{{ route('teacher-details', base64_encode($teacher->id)) }}"
                                                        class="rts-btn w-100 mb-3 text-center mt-2 d-flex align-items-center justify-content-center"
                                                        wire:click="modalbookLesson({{ $teacher->id }})"
                                                        wire:loading.attr="disabled"
                                                        wire:target="modalbookLesson({{ $teacher->id }})">

                                                        <span wire:loading.remove
                                                            wire:target="modalbookLesson({{ $teacher->id }})">
                                                            {{ __('ms_lang.show_detail') }}
                                                        </span>

                                                        <span wire:loading
                                                            wire:target="modalbookLesson({{ $teacher->id }})">
                                                            <div class="spinner-border spinner-border-sm me-2"
                                                                role="status"></div>
                                                            {{ __('ms_lang.loading') }}
                                                        </span>
                                                    </a>
                                                    {{-- @endforeach --}}



                                                    {{-- ============================================= --}}
                                                    {{-- <a href="#" class="rts-btn w-100 mb-3">
                                                    {{ __('ms_lang.reserve_seat') }}
                                        </a> --}}






                                                    <a href="{{ route('teacher-details', base64_encode($teacher->id)) }}"
                                                        class="rts-btn text-dark w-100 btn-border mt-2">
                                                        {{ __('ms_lang.talk_to_teacher') }}
                                                    </a>

                                                    <a href="{{ route('teacher-details', base64_encode($teacher->id)) }}#targetSection"
                                                        class="d-block mt-4 text-decoration-underline text-primary">
                                                        {{ __('ms_lang.show_available_times') }}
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
                                                            <span>@lang('ms_lang.courses')
                                                                {{ $teacher->courses->count() }}</span>
                                                        </div>
                                                    </div>





                                                    <div class="btns-flx va-fave">
                                                        <a href=""
                                                            wire:click.prevent="addToMyFavourite({{ $teacher?->id }})"
                                                            class="text-dark">

                                                            @if ($teacher->favoritedByStudents?->contains('id', auth()->id()))
                                                                <i class="fas fa-heart text-danger"></i>
                                                            @else
                                                                <i class="far fa-heart"></i>
                                                            @endif
                                                        </a>


                                                        <a href="javascript:void(0)" class="text-dark"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#shareModal{{ $teacher->id }}"><i
                                                                class="fal fa-paper-plane"></i></a>



                                                        <div class="modal fade" id="shareModal{{ $teacher->id }}"
                                                            tabindex="-1">
                                                            <div class="modal-dialog modal-dialog-centered">
                                                                <div class="modal-content"
                                                                    style="border-radius:20px ">
                                                                    <div class="modal-header">

                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal"></button>
                                                                        <div class="col-12 text-center">
                                                                            <h5 class="modal-title">
                                                                                {{ __('ms_lang.share_profile_title') }}
                                                                            </h5>
                                                                        </div>

                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="social-grid">
                                                                            <a href="https://wa.me/?text={{ urlencode(route('teacher-details', base64_encode($teacher->id))) }}"
                                                                                target="_blank"
                                                                                class="social-btn whatsapp"
                                                                                title="WhatsApp">
                                                                                <svg fill="currentColor"
                                                                                    viewBox="0 0 16 16">
                                                                                    <path
                                                                                        d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z" />
                                                                                </svg>
                                                                            </a>

                                                                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('teacher-details', base64_encode($teacher->id))) }}"
                                                                                target="_blank"
                                                                                class="social-btn facebook">
                                                                                <svg fill="currentColor"
                                                                                    viewBox="0 0 16 16">
                                                                                    <path
                                                                                        d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z" />
                                                                                </svg>
                                                                            </a>

                                                                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('teacher-details', base64_encode($teacher->id))) }}"
                                                                                target="_blank"
                                                                                class="social-btn twitter">
                                                                                <svg fill="currentColor"
                                                                                    viewBox="0 0 16 16">
                                                                                    <path
                                                                                        d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z" />
                                                                                </svg>
                                                                            </a>

                                                                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('teacher-details', base64_encode($teacher->id))) }}"
                                                                                target="_blank"
                                                                                class="social-btn linkedin">
                                                                                <svg fill="currentColor"
                                                                                    viewBox="0 0 16 16">
                                                                                    <path
                                                                                        d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854V1.146zm4.943 12.248V6.169H2.542v7.225h2.401zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248-.822 0-1.359.54-1.359 1.248 0 .694.521 1.248 1.327 1.248h.016zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016a5.54 5.54 0 0 1 .016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225h2.4z" />
                                                                                </svg>
                                                                            </a>

                                                                            <a href="https://t.me/share/url?url={{ urlencode(route('teacher-details', base64_encode($teacher->id))) }}"
                                                                                target="_blank"
                                                                                class="social-btn telegram">
                                                                                <svg fill="currentColor"
                                                                                    viewBox="0 0 16 16">
                                                                                    <path
                                                                                        d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8.287 5.906c-.778.324-2.334.994-4.666 2.01-.378.15-.577.298-.595.442-.03.243.275.339.69.47l.175.055c.408.133.958.288 1.243.294.26.006.549-.1.868-.32 2.179-1.471 3.304-2.214 3.374-2.23.05-.012.12-.026.166.016.047.041.042.12.037.141-.03.129-1.227 1.241-1.846 1.817-.193.18-.33.307-.358.336a8.154 8.154 0 0 1-.188.186c-.38.366-.664.64.015 1.088.327.216.589.393.85.571.284.194.568.387.936.629.093.06.183.125.27.187.331.236.63.448.997.414.214-.02.435-.22.547-.82.265-1.417.786-4.486.906-5.751a1.426 1.426 0 0 0-.013-.315.337.337 0 0 0-.114-.217.526.526 0 0 0-.31-.093c-.3.005-.763.166-2.984 1.09z" />
                                                                                </svg>
                                                                            </a>

                                                                            {{-- <a href="mailto:?body={{ urlencode( route('teacher-details', base64_encode($teacher->id))) }}"
                                                                class="social-btn email" target="_blank" >
                                                                <svg fill="currentColor" viewBox="0 0 16 16">
                                                                    <path d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414.05 3.555ZM0 4.697v7.104l5.803-3.558L0 4.697ZM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586l-1.239-.757Zm3.436-.586L16 11.801V4.697l-5.803 3.546Z" />
                                                                </svg>
                                                                </a> --}}

                                                                            @php
                                                                                $teacherEmail = $teacher->email;
                                                                                $subject = urlencode(
                                                                                    'Hello, MR/MRS ' . $teacher->name,
                                                                                );
                                                                                $body = urlencode(
                                                                                    "Hi!\n\nI wanted to share this teaching experience with you:\n" .
                                                                                        url('/') .
                                                                                        "\n\nThank you!",
                                                                                );
                                                                            @endphp


                                                                            <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ $teacherEmail }}&su={{ $subject }}&body={{ $body }}"
                                                                                class="social-btn email"
                                                                                target="_blank">
                                                                                <svg fill="currentColor"
                                                                                    viewBox="0 0 16 16" width="20"
                                                                                    height="20"
                                                                                    style="vertical-align: middle; margin-right: 6px;">
                                                                                    <path
                                                                                        d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414.05 3.555ZM0 4.697v7.104l5.803-3.558L0 4.697ZM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586l-1.239-.757Zm3.436-.586L16 11.801V4.697l-5.803 3.546Z" />
                                                                                </svg>
                                                                            </a>




                                                                            <a href="https://reddit.com/submit?url={{ urlencode(route('teacher-details', base64_encode($teacher->id))) }}"
                                                                                target="_blank"
                                                                                class="social-btn reddit">
                                                                                <svg fill="currentColor"
                                                                                    viewBox="0 0 16 16">
                                                                                    <path
                                                                                        d="M6.167 8a.831.831 0 0 0-.83.83c0 .459.372.84.83.831a.831.831 0 0 0 0-1.661zm1.843 3.647c.315 0 1.403-.038 1.976-.611a.232.232 0 0 0 0-.306.213.213 0 0 0-.306 0c-.353.363-1.126.487-1.67.487-.545 0-1.308-.124-1.671-.487a.213.213 0 0 0-.306 0 .213.213 0 0 0 0 .306c.564.563 1.652.61 1.977.61zm.992-2.807c0 .458.373.83.831.83.458 0 .83-.381.83-.83a.831.831 0 0 0-1.66 0z" />
                                                                                    <path
                                                                                        d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.828-1.165c-.315 0-.602.124-.812.325-.801-.573-1.9-.945-3.121-.993l.534-2.501 1.738.372a.83.83 0 1 0 .83-.869.83.83 0 0 0-.744.468l-1.938-.41a.203.203 0 0 0-.153.028.186.186 0 0 0-.086.134l-.592 2.788c-1.24.038-2.358.41-3.17.992-.21-.2-.496-.324-.81-.324a1.163 1.163 0 0 0-.478 2.224c-.02.115-.029.23-.029.353 0 1.795 2.091 3.256 4.669 3.256 2.577 0 4.668-1.451 4.668-3.256 0-.114-.01-.238-.029-.353.401-.181.688-.592.688-1.069 0-.65-.525-1.165-1.165-1.165z" />
                                                                                </svg>
                                                                            </a>

                                                                            <button
                                                                                onclick="copyLink('{{ route('teacher-details', base64_encode($teacher->id)) }}',this)"
                                                                                class="social-btn copy"
                                                                                title="Copy Link">
                                                                                <svg fill="currentColor"
                                                                                    viewBox="0 0 16 16">
                                                                                    <path
                                                                                        d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                                                                                    <path
                                                                                        d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                                                                                </svg>
                                                                            </button>
                                                                        </div>
                                                                        <div class="share-text">
                                                                            {{ __('ms_lang.share_profile_text') }}

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>





                                                        <script>
                                                            function copyLink(url, button) {
                                                                // alert(url);

                                                                navigator.clipboard.writeText(url).then(() => {
                                                                    // نغيّر شكل الأيقونة مؤقتاً
                                                                    let originalHTML = button.innerHTML;

                                                                    button.innerHTML = `
            <svg fill="green" viewBox="0 0 16 16">
                <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z"/>
            </svg>
        `;
                                                                    setTimeout(() => {
                                                                        button.innerHTML = originalHTML;
                                                                    }, 2000);
                                                                }).catch(err => {
                                                                    console.error('Failed to copy link: ', err);
                                                                    // alert('تعذر نسخ الرابط. يرجى المحاولة مرة أخرى.');
                                                                });
                                                            }
                                                        </script>










                                                        <a href="{{ $teacher->intro_video }}"
                                                            class="video-play-button play-video popup-video"
                                                            class="text-dark">
                                                            <i class="fal fa-clapperboard-play"></i>
                                                        </a>



                                                    </div>

                                                    @php
                                                        $data = getUserCurriculumData($teacher?->id);
                                                    @endphp

                                                    <div class="hour-instrustor-area">

                                                        @if (count($data['subjects']) > 0)
                                                            <p>
                                                                <strong>
                                                                    {{ app()->getLocale() == 'ar' ? 'يعلم:' : 'Teaches:' }}
                                                                </strong>
                                                                @php
                                                                    $subjectNames = [];
                                                                    foreach ($data['subjects'] as $subject) {
                                                                        $subjectNames[] = $subject->name;
                                                                    }
                                                                    echo implode(', ', $subjectNames);
                                                                @endphp
                                                            </p>
                                                        @endif


                                                        @if (count($data['langs']) > 0)
                                                            <p>
                                                                <strong>
                                                                    {{ app()->getLocale() == 'ar' ? 'يتحدث:' : 'Talks:' }}
                                                                </strong>
                                                                @php
                                                                    $langPairs = [];
                                                                    foreach ($data['langs'] as $lang) {
                                                                        $langPairs[] = trim(
                                                                            ($lang->name ?? '') .
                                                                                ' ' .
                                                                                ($lang->lang ?? ''),
                                                                        );
                                                                    }
                                                                    echo implode(', ', $langPairs);
                                                                @endphp
                                                            </p>
                                                        @endif



                                                        @if (isset($teacher->bio))
                                                            <p>
                                                                <strong>
                                                                    {{ app()->getLocale() == 'ar' ? 'عن:' : 'About:' }}
                                                                </strong>
                                                                {!! cut_arabic_text($teacher->bio, 335) ?? '' !!} ...
                                                            </p>
                                                        @endif




                                                    </div>
                                                </div>



                                            </div>
                                        </div>










                                        <div class="col-md-5" style="direction: ltr">

                                            <div>

                                                {{-- <div class="col p-2">
                                                <a href="{{ route('teacher-details', base64_encode($teacher->id)) }}"
                                    class="mt-3 text-center w-100 d-block text-primary">

                                    {{ __('ms_lang.show_available_times') }}
                                    </a>
                                </div>
                                --}}


                                                <div class="row p-0 m-0" wire:key="teacher-{{ $teacher->id }}">
                                                    <!-- Time Selection -->


                                                    <div class="col-md-4">
                                                        {{-- <span class="mb-3">{{ __('ms_lang.time') }}</span> --}}



                                                        {{-- ============================================================================ --}}

                                                        <div class="time-slots"
                                                            style="overflow-y: auto; max-height: 220px; scrollbar-width: thin;margin-top: 50px;">

                                                            @if (count($this->getRemainingAvailableSlots($teacher->id)) > 0)
                                                                @foreach ($this->getRemainingAvailableSlots($teacher->id) as $time)
                                                                    <div class="p-0 m-0  time-slot
                                             {{ ($selectedTimes[$teacher->id] ?? '') === $time['time'] ? 'selected' : '' }}"
                                                                        wire:click="selectTime('{{ $time['time'] }}', {{ $teacher->id }})">
                                                                        {{ $time['time'] }}


                                                                        {{ intval(Str::before($time['time'], ':')) < 12 ? 'AM' : 'PM' }}

                                                                    </div>
                                                                @endforeach
                                                            @else
                                                                <div class="p-0 m-0  time-slot">
                                                                    {{ __('ms_lang.no_available_times') }}
                                                                </div>
                                                            @endif
                                                        </div>


                                                        {{-- ============================================================================= --}}

                                                        {{-- @if ($btn)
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
                                                    @endif --}}


                                                    </div>




                                                    <!-- Calendar -->
                                                    <div class="col-md-8 p-0 m-0">





                                                        @php
                                                            $month = $currentMonthx[$teacher->id] ?? $currentMonth;
                                                            $year = $currentYearx[$teacher->id] ?? $currentYear;
                                                            $monthName = \Carbon\Carbon::createFromDate(
                                                                $year,
                                                                $month,
                                                                1,
                                                            )->format('F Y');
                                                        @endphp




                                                        <div class="calendar-header">
                                                            <button wire:click="previousMonth({{ $teacher->id }})"
                                                                class="btn btn-link">
                                                                <i class="fa-solid fa-chevron-left"
                                                                    style="color:#333;font-size:16px"></i>
                                                            </button>
                                                            <span class="mb-0">{{ $monthName }}</span>
                                                            <button wire:click="nextMonth({{ $teacher->id }})"
                                                                class="btn btn-link">
                                                                <i class="fa-solid fa-chevron-right"
                                                                    style="color:#333;font-size:16px"></i>
                                                            </button>
                                                        </div>
                                                        <div class="calendar-container p-0 m-0">
                                                            <!-- Calendar Header -->


                                                            <!-- Days of Week -->
                                                            <div class="calendar-weekdays">
                                                                <div class="weekday">Sa</div>

                                                                <div class="weekday">Su</div>
                                                                <div class="weekday">Mo</div>
                                                                <div class="weekday">Tu</div>
                                                                <div class="weekday">We</div>
                                                                <div class="weekday">Th</div>
                                                                <div class="weekday">Fr</div>
                                                            </div>

                                                            <!-- Calendar Days -->


                                                            {{-- ===================================== --}}

                                                            <div class="calendar-days">
                                                                @php
                                                                    $weeks = $this->getCalendarDays($teacher->id);
                                                                @endphp

                                                                @foreach ($weeks as $week)
                                                                    @foreach ($week as $day)
                                                                        @php
                                                                            $currentDay =
                                                                                $selectedDates[$teacher->id] ??
                                                                                \Carbon\Carbon::now()->toDateString();
                                                                        @endphp
                                                                        <style>
                                                                            .calendar-day:hover {
                                                                                background-color: #000 !important;
                                                                            }
                                                                        </style>
                                                                        <div wire:key="calendar-{{ $teacher->id }}-{{ $day['date'] }}"
                                                                            @if ($day['isToday']) @if ($currentDay === $day['date'])
                                                          style="background-color: #7A57D9;"
                                                        @else
                                                        style="text-decoration: underline;text-decoration-style:dotted;
                                                     background:unset !important ;border: 1px solid #7A57D9;
                                                        color: #7A57D9;" @endif
                                                                            @endif
                                                                            wire:click="selectDate('{{ $day['date'] }}', {{ $teacher->id }})"
                                                                            {{-- wire:loading.class="loading" --}}
                                                                            wire:target="selectDate('{{ $day['date'] }}', {{ $teacher->id }})"
                                                                            class="calendar-day
                                                    {{ !$day['isCurrentMonth'] ? 'other-month' : '' }}
                                                    {{ $day['isPast'] ? 'past-day' : '' }}
                                                    @if ($currentDay === $day['date']) selected
                                                    @elseif (in_array($day['date'], $this->getAvailableDates($teacher->id)) && $day['isPast'])
                                                        available-past
                                                    @elseif (in_array($day['date'], $this->getAvailableDates($teacher->id)))
                                                        available @endif"
                                                                            {{-- @if ($day['isPast']) style="pointer-events:none" class="cpast"@else class="cfuture" @endif --}}>
                                                                            {{-- Normal state --}}
                                                                            <span wire:loading.remove
                                                                                wire:target="selectDate('{{ $day['date'] }}', {{ $teacher->id }})">
                                                                                {{ $day['day'] }}
                                                                            </span>

                                                                            {{-- Loading state --}}
                                                                            <span wire:loading
                                                                                wire:target="selectDate('{{ $day['date'] }}', {{ $teacher->id }})">
                                                                                <div class="spinner-border spinner-border-sm"
                                                                                    role="status"></div>
                                                                            </span>
                                                                        </div>
                                                                    @endforeach
                                                                @endforeach
                                                            </div>







                                                            {{-- ======================================= --}}



                                                        </div>
                                                    </div>

                                                </div>
                                                <!-- Selected Values -->

                                                <div class="mt-4 p-3 bg-light rounded col-12"
                                                    wire:key="teacher-{{ $teacher->id }}">
                                                    {{-- @if ($selectedDates[$teacher->id] ?? false) --}}
                                                    <strong>@lang('ms_lang.date'):
                                                        {{ ($selectedDates[$teacher->id] ?? $selectedDate) . '    ' }}</strong>
                                                    {{-- @endif --}}

                                                    @if (isset($selectedTimes[$teacher->id]))

                                                        @lang('ms_lang.time'):
                                                        {{ intval(Str::before($selectedTimes[$teacher->id], ':')) < 12
                                                            ? ' ' . $selectedTimes[$teacher->id] . 'صباحا'
                                                            : ' ' . $selectedTimes[$teacher->id] . 'مساء' }}

                                                    @endif
                                                </div>










                                            </div>




                                            {{-- ============================================================================================ --}}


                                        </div>
                                    </div>
                                </div>
                            @endforeach


                            {{ $teachers->links('components.layouts.pagination') }}
                        @else
                            <div class="alert alert-warning col-12 text-center d-flex justify-content-center align-items-center"
                                role="alert">
                                {{ __('ms_lang.no_teachers_found') }}
                            </div>

                        @endif








                    </div>
                </div>




            </div>
        </div>

















        {{-- ==============================csss============================================= --}}


        <style>
            .share-btn {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border: none;
                padding: 14px 32px;
                border-radius: 12px;
                font-weight: 600;
                font-size: 1.05rem;
                color: white;
                cursor: pointer;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
                display: inline-flex;
                align-items: center;
                gap: 8px;
            }

            .share-btn:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
            }

            .share-btn:active {
                transform: translateY(-1px);
            }

            .modal-dialog {
                max-width: 450px;
            }

            .modal-content {
                border-radius: 24px;
                border: none;
                overflow: hidden;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
                background: white;
            }

            .modal-header {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border: none;
                padding: 28px 28px 24px;
                position: relative;
            }

            .modal-title {
                color: white;
                font-size: 1.5rem;
                font-weight: 700;
                letter-spacing: -0.5px;
            }

            .btn-close {
                filter: brightness(0) invert(1);
                opacity: 0.8;
                transition: opacity 0.2s;
            }

            .btn-close:hover {
                opacity: 1;
            }

            .modal-body {
                padding: 32px 28px;
            }

            .social-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 16px;
            }

            .social-btn {
                width: 90px;
                height: 90px;
                border-radius: 20px;
                border: none;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                text-decoration: none;
                transition: all 0.3s ease;
                font-size: 0;
                position: relative;
                overflow: hidden;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
                cursor: pointer;
            }

            .social-btn::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(255, 255, 255, 0.1);
                opacity: 0;
                transition: opacity 0.3s;
            }

            .social-btn:hover {
                transform: translateY(-8px);
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
            }

            .social-btn:hover::before {
                opacity: 1;
            }

            .social-btn svg {
                width: 42px;
                height: 42px;
                position: relative;
                z-index: 1;
            }

            .whatsapp {
                background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            }

            .facebook {
                background: linear-gradient(135deg, #1877F2 0%, #0A66C2 100%);
            }

            .twitter {
                background: linear-gradient(135deg, #1DA1F2 0%, #1a8cd8 100%);
            }

            .linkedin {
                background: linear-gradient(135deg, #0A66C2 0%, #004182 100%);
            }

            .telegram {
                background: linear-gradient(135deg, #0088CC 0%, #0068a1 100%);
            }

            .email {
                background: linear-gradient(135deg, #EA4335 0%, #c5221f 100%);
            }

            .reddit {
                background: linear-gradient(135deg, #FF4500 0%, #cc3700 100%);
            }

            .copy {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }

            .divider {
                height: 1px;
                background: linear-gradient(to right, transparent, #e0e0e0, transparent);
                margin: 20px 0;
            }

            .share-text {
                text-align: center;
                color: #666;
                font-size: 0.95rem;
                margin-top: 20px;
                padding-top: 20px;
                border-top: 1px solid #f0f0f0;
            }

            @media (max-width: 480px) {
                .modal-dialog {
                    max-width: 100%;
                }

                .social-grid {
                    gap: 12px;
                }

                .social-btn {
                    width: 75px;
                    height: 75px;
                }

                .social-btn svg {
                    width: 36px;
                    height: 36px;
                }
            }
        </style>



        {{-- ==================================================================== --}}


        <div class="modal fade book-modal" wire:ignore.self id="newOrderModal-find-teacher" tabindex="-1"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-body p-5">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="fal fa-times"></i>
                        </button>

                        <div class="">
                            <p class="pb-0 mb-1">
                                {{ __('ms_lang.book_private_lesson') }}
                            </p>
                            <div>{{ $teacher->name ?? '' }}</div>


                        </div>
                        <hr>


                        <div class="book-detailss">
                            {{-- <div class="bboox">

                            <p>{{ $teacher->name ?? '' }} -

                    </p>

                </div> --}}


                            <div class="container p-0">
                                <div class="row g-0">


                                    <div class="col-md-3">
                                        <div class="book-detailss">
                                            <div class="bboox">
                                                <p> {{ __('ms_lang.price') }} </p>
                                                <span style="display: inline-flex; align-items: center; gap: 4px;"
                                                    class="d-flex">
                                                    {{ number_format($newprice ?? $bookprice, 2) }}
                                                    <img src="{{ asset('flags/SAR.png') }}" alt="SAR"
                                                        style="width: 20px; height: 20px;">
                                                </span>
                                            </div>

                                            <div class="bboox">
                                                <p>{{ __('ms_lang.duration') }}</p>
                                                <span>M {{ $classperiod ?? '60' }} </span>
                                            </div>


                                            <div class="bboox">
                                                <p>{{ __('ms_lang.subject') }}</p>
                                                <span>{{ @$booksubject->name ?? '' }}</span>
                                            </div>

                                        </div>

                                    </div>

                                    <div class="col-md-9">
                                        <div style="direction:ltr ">
                                            {{ \Carbon\Carbon::parse($selectedDate)->format('j F Y') }}
                                        </div>
                                        <hr>

                                        <div class="book-consel">


                                            <div>
                                                <label for="subject">{{ __('ms_lang.choose_subject') }}:</label>
                                                <select wire:model.live="booksubject_id" id="subject"
                                                    class="form-select">
                                                    <option value="">-- {{ __('ms_lang.choose_subject') }} --
                                                    </option>
                                                    @foreach (@$prices as $p)
                                                        <option value="{{ @$p->subject_id }}">
                                                            {{ @$p->subject->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>


                                            <div class="mt-3">
                                                <label for="classnotes">{{ __('ms_lang.classnotes') }}</label>
                                                <input type="text" wire:model.live="class_notes" id="classnotes"
                                                    class="form-control" />
                                            </div>



                                            <div class="mt-3">
                                                <label class="p-0 m-0"
                                                    for="classdate">{{ __('ms_lang.choose_duration') }}:</label>
                                                <div class="wrap-card border-0 py-0 my-0">
                                                    <label class="segmented" aria-label="اختيار مدة الحصة">

                                                        <input type="checkbox" wire:model.live="xcheck"
                                                            aria-label="بدّل المدة" />


                                                        <div class="opt" href="#" data-second>
                                                            <span>30 {{ __('ms_lang.minutes') }}</span>
                                                            <small>—<span class="price-badge">
                                                                    {{ $bookprice / 2 ?? '0' }}
                                                                    <i class="sicon-sar"></i></span>
                                                            </small>
                                                        </div>

                                                        <div class="opt" href="#" data-first>
                                                            <span>60 {{ __('ms_lang.minutes') }}</span>
                                                            <small>—<span class="price-badge">
                                                                    {{ $bookprice ?? '0' }}
                                                                    <i class="sicon-sar"></i></span>
                                                            </small>
                                                        </div>

                                                        <span class="thumb" aria-hidden="true"></span>
                                                    </label>

                                                </div>
                                            </div>










                                            {{-- <br class=""> --}}
                                            <div class="col-12 text-center mt-5">
                                                <button wire:click="startBookSeat()" wire:loading.attr="disabled"
                                                    wire:target="startBookSeat" style="color:white; cursor:pointer;"
                                                    class="rts-btn btn-primary col-12"
                                                    @if (!$booksubject_id) disabled @endif>
                                                    <span wire:loading.remove wire:target="startBookSeat">
                                                        @lang('ms_lang.book_a_seat')
                                                    </span>
                                                    <span wire:loading wire:target="startBookSeat">
                                                        <i class="fas fa-spinner fa-spin"></i>
                                                        @lang('ms_lang.loading')
                                                    </span>
                                                </button>
                                            </div>





                                        </div>




                                    </div>





                                </div>
                            </div>















                        </div>
                    </div>
                </div>
            </div>


        </div>


        <style>
            .users-area span,
            .stars-area span {
                font-weight: 550;
                color: #333;
            }
        </style>




        {{-- ================================================================ --}}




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




        {{-- ==================================================================== --}}






        <script>
            document.addEventListener('livewire:init', () => {
                Livewire.on('paycheck', (data) => {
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




        <script>
            document.addEventListener('livewire:init', () => {
                Livewire.on('booked_from_wallet', (data) => {
                    Swal.fire({
                        showConfirmButton: true,
                        confirmButtonText: 'Got it!',
                        width: 400,
                        background: '#fff',
                        customClass: {
                            popup: 'custom-swal-popup',
                            confirmButton: 'custom-swal-confirm-button'
                        },
                        html: `
                <div style="text-align: center; padding: 10px;">
                    <div class="success-icon" style="
                        font-size: 64px;
                        margin-bottom: 16px;
                        animation: pop 0.4s ease;
                    ">
                        🎉
                    </div>
                    <h2 style="
                        font-size: 24px;
                        margin-bottom: 8px;
                        color: #333;
                    ">
                        ${data[0].title ?? 'Success!'}
                    </h2>
                    <p style="
                        font-size: 16px;
                        color: #555;
                        margin: 0;
                    ">
                        ${data[0].text ?? 'Your booking from wallet is confirmed.'}
                    </p>
                </div>
            `
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.reload();
                        }
                    });


                });
            });
        </script>








        {{-- ============================== --}}






        <script>
            document.addEventListener('livewire:init', () => {
                Livewire.on('select_child', (data) => {
                    const children = data[0]?.children;
                    let siteurl = @json(asset('/uploads'));

                    if (!children || children.length === 0) {
                        Swal.fire('No children found', '', 'error');
                        return;
                    }

                    let childrenHtml = '';
                    children.forEach(child => {
                        childrenHtml += `
                <div
                    id="child-${child.id}"
                    style="display:flex; align-items:center; margin-bottom:12px; cursor:pointer; padding:5px; border-radius:6px; transition:0.2s; border:1px solid #eee;"
                    onclick="selectChild(${child.id})"
                    onmouseover="this.style.backgroundColor='#f0f0f0'"
                    onmouseout="this.style.backgroundColor=this.dataset.selected === 'true' ? '#d1e7fd' : 'transparent'"
                    data-selected="false"
                >
                    <img src="${siteurl}/${child.img || '/avatar.png'}" style="width:50px; height:50px; border-radius:50%; margin-right:12px;">
                    <span style="font-size:16px; color:#333;">${child.name}</span>
                </div>
            `;
                    });

                    let selectedChildId = null;

                    Swal.fire({
                        confirmButtonText: 'Confirm',
                        width: 500,
                        showCloseButton: true,
                        allowOutsideClick: false,
                        customClass: {
                            popup: 'custom-swal-popup',
                            confirmButton: 'custom-swal-confirm-button'
                        },
                        html: `
                <div style="text-align: center; padding: 20px;">
                    <div style="font-size: 70px; margin-bottom: 20px; animation: pop 0.5s ease;">
                        👨‍👧‍👦
                    </div>
                    <h2 style="font-size: 26px; margin-bottom: 20px; color: #333; font-weight: 700;">
                        Select a Child
                    </h2>
                    <div style="max-height:300px; overflow-y:auto; text-align:left;">
                        ${childrenHtml}
                    </div>
                </div>
            `,
                        didOpen: () => {
                            window.selectChild = function(childId) {
                                // Reset all children background
                                children.forEach(c => {
                                    let el = document.getElementById(`child-${c.id}`);
                                    el.dataset.selected = 'false';
                                    el.style.backgroundColor = 'transparent';
                                });

                                // Highlight selected child
                                let selectedEl = document.getElementById(`child-${childId}`);
                                selectedEl.dataset.selected = 'true';
                                selectedEl.style.backgroundColor = '#d1e7fd'; // light blue

                                selectedChildId = childId; // store selected child
                            }
                        },
                        preConfirm: () => {
                            if (!selectedChildId) {
                                Swal.showValidationMessage('Please select a child first');
                                return false;
                            }
                            // Call Livewire method to book the seat
                            @this.call('bookSeatForChild', selectedChildId);
                        }
                    });
                });
            });
        </script>








        {{-- ===================================== --}}


    </div>



    @push('scripts')
        <script>
            // @ts-nocheck
            document.addEventListener('livewire:initialized', () => {
                @this.on('unauth', (event) => {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Unauthorized',
                        text: event.message,
                        showConfirmButton: true,
                        confirmButtonText: 'Close'
                    });
                });



                @this.on('open_new_order_modal-find-teacher', () => {
                    $('#newOrderModal-find-teacher').modal('show');
                });


            });
        </script>


        {{-- =================================================================== --}}



        {{-- ================================================================== --}}
    @endpush




    {{-- ======================================================================== --}}



    <script>
        Livewire.on('refreshDatepicker', function(date) {
            $('#datetimepicker').data("DateTimePicker").date(date);
        });

        $('#datetimepicker').on("dp.change", function(e) {
            let date = e.date ? e.date.format('Y-m-d') : '';
            @this.set('start_date', date);
        });
    </script>

    @push('scripts')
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
                //generate date to highlight
                var today = new Date();
                // var dateToHilight = [];
                // today.setDate(today.getDate() - 5);

                //   for(var i=0;i<10;i++){
                //      var d = today.getDate();
                //      if(d<10)
                // 	d = "0"+d;
                //      var m = today.getMonth()+1;
                //      if(m<10)
                // 	m = "0"+m;
                //      var date = m+'/'+d+'/'+today.getFullYear();
                //      today.setDate(today.getDate() + 1);
                //      dateToHilight.push(date);
                //   }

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






    <script>
        document.addEventListener('livewire:load', () => {
            const minInput = document.querySelector('input[name="range-min"]');
            const maxInput = document.querySelector('input[name="range-max"]');

            minInput.addEventListener('input', e => {
                Livewire.dispatch('priceUpdated', {
                    field: 'priceMin',
                    value: e.target.value
                });
            });

            maxInput.addEventListener('input', e => {
                Livewire.dispatch('priceUpdated', {
                    field: 'priceMax',
                    value: e.target.value
                });
            });
        });
    </script>









</div>
</div>
