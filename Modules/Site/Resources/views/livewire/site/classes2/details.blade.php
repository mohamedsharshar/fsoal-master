<div>
    @section('title')
    @php
    $title = $class->title;
    if (is_array($title)) {
    $title = $title[app()->getLocale()] ?? reset($title);
    }
    @endphp
    @endsection
    <!-- course details breadcrumb -->
    <div class="course-details-breadcrumb-1 bg_image rts-section-gap">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="single-course-left-align-wrapper">

                        <h3 class="suup-title">{{ $class->subject->name }}</h3>
                        <h1 class="title">
                            @php
                            $title = $class->title;
                            if (is_array($title)) {
                            $title = $title[app()->getLocale()] ?? reset($title);
                            }
                            @endphp
                        </h1>


                        <div class="course-instructor mb-4">
                            <img src="{{ img_chk_exist($class->teacher->img) }}" alt=" teacher image">
                            <span class="instructor-name">
                                {{ $class->teacher->name }}

                                <div class="rating-area">
                                    <div>
                                        <span>{{ $class->teacher->rating ?: 0.0 }}</span>
                                        @for ($i = 0; $i < floor($class->teacher->rating); $i++)
                                            <i class="fa-sharp fa-solid fa-star"></i>
                                            @endfor
                                    </div>

                                    <span>@lang('ms_lang.rates_of_students', ['rated' => $class->userRates?->count() ?: 0, 'total' => $class->userRates?->count() ?: 0])</span>
                                </div>
                            </span>
                        </div>




                        <div class="rating-area">

                            <div class="calender-area-stars">
                                <i class="fal fa-clock"></i>
                                <span>@lang('ms_lang.date_of_creation', ['date' => parseDate($class->created_at)?->translatedFormat('M Y')])</span>
                            </div>

                            <div class="students">
                                <i class="fal fa-globe"></i>
                                <span>English / Arabic</span>
                            </div>



                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- course details breadcrumb end -->


    <!-- course details area start -->
    <div class="rts-course-area rts-section-gap">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8 order-cl-1 order-lg-1 order-md-2 order-sm-2 order-2">


                    <div class="course-content-wrapper">


                        <div class="module-wrapper mb-20">
                            <h6 class="title">@lang('ms_lang.what_will_you_learn')</h6>
                            <div class="inner-content">
                                <div class="single-wrapper">
                                    {!! $class->lessonPlan?->objectives ?: __('ms_lang.no_data') !!}
                                </div>
                            </div>

                        </div>


                        <h5 class="title">@lang('ms_lang.subject_description')</h5>

                        {!! $class->description ?: __('ms_lang.no_data') !!}

                    </div>

                    <div class="course-content-wrapper-main">
                        @if ($class->type == 'package')
                        <!-- course content accordion area -->
                        <div class="accordion mt--30" id="accordionExample">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne" aria-expanded="true"
                                        aria-controls="collapseOne">
                                        @php
                                        $title = $class->title;
                                        if (is_array($title)) {
                                        $title = $title[app()->getLocale()] ?? reset($title);
                                        }
                                        @endphp
                                        <span>{{ getLocalizedValue($class->title) }}</span>
                                        <span>{{ __('ms_lang.minutes_lectures', ['lectures' => $class->classes->count(), 'time' => $class->sumTotalTime()]) }}</span>
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show"
                                    aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">

                                        @php
                                        $short = $class->short_description;
                                        if (is_string($short)) {
                                        $decoded = json_decode($short, true);
                                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                        $short = $decoded[app()->getLocale()] ?? reset($decoded);
                                        }
                                        } elseif (is_array($short)) {
                                        $short = $short[app()->getLocale()] ?? reset($short);
                                        }
                                        @endphp
                                        {!! $short ?: __('ms_lang.no_data') !!}

                                        @foreach ($class->classes as $subClass)
                                        <div class="leso-one">
                                            <a href="#" class="play-vedio-wrapper">
                                                <div class="left">
                                                    <i class="fal fa-video-camera"></i>
                                                    <span>{{ "$loop->iteration- $subClass->title" }}</span>
                                                </div>
                                                <div class="right">
                                                    <i class="fa fa-lock text-danger ms-2"></i>
                                                    <span>{{ sprintf('%H:%i:%s', getMinutesInterval($subClass->duration_minutes)->totalHours, getMinutesInterval($subClass->duration_minutes)->toArray()['minutes']) }}</span>
                                                </div>
                                            </a>

                                            {!! $subClass->short_description ?: __('ms_lang.no_data') !!}




                                            <div class="btns-flx">
                                                <a href=""
                                                    class="rts-btn text-dark btn-border d-block w-100"><i
                                                        class="fal fa-file-download"></i>@lang('ms_lang.work_paper')</a>

                                                {{-- <a href=""
                                                            class="rts-btn text-dark btn-border d-block w-100"><i
                                                                class="fal fa-file-pen"></i> اختبار الدرس و احصل علي 250
                                                            نقطة
                                                            مكافأة </a> --}}
                                            </div>


                                        </div>
                                        @endforeach


                                        <a href="#" class="rts-btn btn-primary w-100"><i
                                                class="fal fa-file-pen"></i>
                                            @lang('ms_lang.unit_exam')
                                        </a>



                                    </div>
                                </div>
                            </div>



                        </div>
                        <!-- course content accordion area end -->
                        @endif



                        <h5 class="title">@lang('ms_lang.know_ur_teacher')</h5>

                        <div class="single-inst mt--40">

                            <div class="single-instructor-area-details">
                                <a href="#" class="thumbnail">
                                    <img src="{{ img_chk_exist($class->teacher->img) }}" alt="instructor">
                                </a>
                                <div class="inner-instrustor-area">
                                    <h5 class="title">{{ $class->teacher->name }}</h5>
                                    <div class="stars-area-wrapper">
                                        <div class="stars-area">
                                            <i class="fa-solid fa-star"></i>
                                            <span>
                                                {{ @$class->teacher->user_average_rating ?? '0' }}
                                                ({{ $class->teacher->userRates?->count() }})</span>
                                        </div>
                                        <div class="users-area">
                                            <i class="fal fa-graduation-cap"></i>
                                            <span>
                                                {{ count(@$class->teacher->uniqueLearners) ?? '0' }}
                                                {{ app()->getLocale() == 'ar' ? 'طالب' : 'learner' }}

                                            </span>
                                        </div>
                                        <div class="users-area">
                                            <i class="fal fa-graduation-cap"></i>
                                            <span>@lang('ms_lang.lessons') {{ $class->teacher->lessons_count }}</span>
                                        </div>
                                        <div class="users-area">
                                            <i class="fal fa-graduation-cap"></i>
                                            <span>@lang('ms_lang.courses')
                                                {{ $class->teacher->teacher_packages?->count() ?: 0 }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <p class="disc">
                                {{ $class->description }}
                            </p>
                        </div>
                    </div>








                    <div class="blog-two">
                        <div class="">
                            <div class="d-flex align-items-center justify-content-between mb--30">

                                <h5 class="title text-end mb-0">@lang('ms_lang.related_classes')</h5>


                                <a href="{{ route('classes.index') }}">@lang('ms_lang.show_all')</a>

                            </div>

                            <div class="owl-carousel custom-nav related-courses-slider courses-cards">
                                <div class="it-slide">
                                    @foreach ($classes as $otherClass)
                                    <div class="course-card">
                                        <a href="#" >
                                            <div class="course-card-header">
                                                <div class="course-card-header-img"><img
                                                        src="{{ img_chk_exist($class->banner_path) }}"
                                                        alt="banner" loading="lazy" />
                                                </div>

                                                @if ($class->discount_amount)
                                                <div class="discount-box">
                                                    <p>{{ rand((100 * $otherClass->discount_amount) / $otherClass->price_per_student) }}
                                                    </p>
                                                </div>
                                                @endif

                                                <div class="course-card-header-overlay">
                                                    <div class="course-effort">
                                                        <span>{{ $class->curriculum?->name }} </span>
                                                    </div>

                                                    <div class="course-effort">
                                                        <span>@lang("ms_lang.$class->type")</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="course-card-content">
                                                <p>{{ $otherClass->subject?->name }}</p>
                                                 @php
                        $title = $otherClass->title;
                        if (is_array($title)) {
                        $title = $title[app()->getLocale()] ?? reset($title);
                        }
                        @endphp
                                                <h6>{{ getLocalizedValue($class->title) }}</h6>

                                                @if ($class->type == 'package')
                                                <ul>
                                                    <li>{{ $otherClass->capacity }} @lang('ms_lang.seats')</li>
                                                    <li>@lang('ms_lang.from_to_date', [
                                                        'from' => parseDate($class->start_date)?->translatedFormat('d'),
                                                        'fromM' => parseDate($class->start_date)?->translatedFormat('M'),
                                                        'to' => parseDate($class->end_date)?->translatedFormat('d'),
                                                        'toM' => parseDate($class->end_date)?->translatedFormat('M'),
                                                        ])</li>
                                                    <li>@lang('ms_lang.lesson_time', ['time' => parseDate($class->class_start_time)?->translatedFormat('H:i A')])</li>
                                                </ul>
                                                @endif

                                                <div class="course-content-bottom">
                                                    <div class="course-instructor">
                                                        <img src="{{ img_chk_exist($class->teacher?->img) }}"
                                                            alt="{{ $otherClass }} teacher image" />
                                                        <span class="instructor-name">
                                                              {{ $otherClass->teacher?->name ?? '' }}

                                                            <div class="rating-area">
                                                                <i class="fa-sharp fa-solid fa-star"></i>
                                                                <span>{{ $otherClass->rating ?: 0.0 }}</span>
                                                            </div>
                                                        </span>
                                                    </div>
                                                    <h4 class="course-price">
                                                        <span class="price">{{ $otherClass->price_per_student }}
                                                            <i class="sicon-sar"></i></span>
                                                    </h4>
                                                </div>
                                                @if (Auth::id() == $otherClass->teacher_id)

                                                @elseif($class->capacity == $otherClass->enrollments->count())
                                                <button disabled
                                                    class="rts-btn w-100 text-center"><i
                                                        class="fal fa-globe"></i>
                                                    @lang('ms_lang.no_seats')
                                                </button>
                                                @else
                                                <a href="{{ route('class-details', ['id' => $otherClass->id]) }}"
                                                    class="rts-btn w-100 text-center"><i
                                                        class="fal fa-globe"></i>
                                                    @lang('ms_lang.book_a_seat')
                                                </a>
                                                @endif
                                            </div>
                                        </a>
                                    </div>
                                    @endforeach
                                </div>
                            </div>


                        </div>
                    </div>








                    <livewire:site::site.classes.testimonials :reviews="$class->teacher?->userRates ?: []" />



                </div>








                <div class="col-lg-4 order-cl-2 order-lg-2 order-md-1 order-sm-1 order-1">
                    <!-- right- sticky bar area -->
                    <div class="right-course-details">
                        <!-- single course-sidebar -->
                        <livewire:site::site.classes.course-side-bar :class="$class" />
                        <!-- single course-sidebar end -->
                    </div>
                    <!-- right- sticky bar area end -->
                </div>
            </div>
        </div>
    </div>
    <!-- course details area end -->

</div>
