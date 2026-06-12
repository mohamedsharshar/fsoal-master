<div>
    <div>

        <div class="modal fade" id="shareModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius:20px ">
                    <div class="modal-header">

                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        <div class="col-12 text-center">
                            <h5 class="modal-title">
                                {{ __('ms_lang.share_class') }}
                            </h5>
                        </div>

                    </div>
                    <div class="modal-body">
                        <div class="social-grid">
                            <a href="https://wa.me/?text={{ urlencode(route('class-details', $class->id)) }}"
                                target="_blank" class="social-btn whatsapp" title="WhatsApp">
                                <svg fill="currentColor" viewBox="0 0 16 16">
                                    <path
                                        d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z" />
                                </svg>
                            </a>

                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('class-details', $class->id)) }}"
                                target="_blank" class="social-btn facebook">
                                <svg fill="currentColor" viewBox="0 0 16 16">
                                    <path
                                        d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z" />
                                </svg>
                            </a>

                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('class-details', $class->id)) }}"
                                target="_blank" class="social-btn twitter">
                                <svg fill="currentColor" viewBox="0 0 16 16">
                                    <path
                                        d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z" />
                                </svg>
                            </a>

                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(route('class-details', $class->id)) }}"
                                target="_blank" class="social-btn linkedin">
                                <svg fill="currentColor" viewBox="0 0 16 16">
                                    <path
                                        d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854V1.146zm4.943 12.248V6.169H2.542v7.225h2.401zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248-.822 0-1.359.54-1.359 1.248 0 .694.521 1.248 1.327 1.248h.016zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016a5.54 5.54 0 0 1 .016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225h2.4z" />
                                </svg>
                            </a>

                            <a href="https://t.me/share/url?url={{ urlencode(route('class-details', $class->id)) }}"
                                target="_blank" class="social-btn telegram">
                                <svg fill="currentColor" viewBox="0 0 16 16">
                                    <path
                                        d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM8.287 5.906c-.778.324-2.334.994-4.666 2.01-.378.15-.577.298-.595.442-.03.243.275.339.69.47l.175.055c.408.133.958.288 1.243.294.26.006.549-.1.868-.32 2.179-1.471 3.304-2.214 3.374-2.23.05-.012.12-.026.166.016.047.041.042.12.037.141-.03.129-1.227 1.241-1.846 1.817-.193.18-.33.307-.358.336a8.154 8.154 0 0 1-.188.186c-.38.366-.664.64.015 1.088.327.216.589.393.85.571.284.194.568.387.936.629.093.06.183.125.27.187.331.236.63.448.997.414.214-.02.435-.22.547-.82.265-1.417.786-4.486.906-5.751a1.426 1.426 0 0 0-.013-.315.337.337 0 0 0-.114-.217.526.526 0 0 0-.31-.093c-.3.005-.763.166-2.984 1.09z" />
                                </svg>
                            </a>

                            @php
                                $subject = urlencode('Hello there,');
                                $body = urlencode(
                                    "Hi!\n\nI wanted to share this teaching experience with you:\n" .
                                        route('class-details', $class->id) .
                                        "\n\nThank you!",
                                );
                            @endphp


                            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=&su={{ $subject }}&body={{ $body }}"
                                class="social-btn email" target="_blank">
                                <svg fill="currentColor" viewBox="0 0 16 16" width="20" height="20"
                                    style="vertical-align: middle; margin-right: 6px;">
                                    <path
                                        d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414.05 3.555ZM0 4.697v7.104l5.803-3.558L0 4.697ZM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586l-1.239-.757Zm3.436-.586L16 11.801V4.697l-5.803 3.546Z" />
                                </svg>
                            </a>




                            <a href="https://reddit.com/submit?url={{ urlencode(route('class-details', $class->id)) }}"
                                target="_blank" class="social-btn reddit">
                                <svg fill="currentColor" viewBox="0 0 16 16">
                                    <path
                                        d="M6.167 8a.831.831 0 0 0-.83.83c0 .459.372.84.83.831a.831.831 0 0 0 0-1.661zm1.843 3.647c.315 0 1.403-.038 1.976-.611a.232.232 0 0 0 0-.306.213.213 0 0 0-.306 0c-.353.363-1.126.487-1.67.487-.545 0-1.308-.124-1.671-.487a.213.213 0 0 0-.306 0 .213.213 0 0 0 0 .306c.564.563 1.652.61 1.977.61zm.992-2.807c0 .458.373.83.831.83.458 0 .83-.381.83-.83a.831.831 0 0 0-1.66 0z" />
                                    <path
                                        d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.828-1.165c-.315 0-.602.124-.812.325-.801-.573-1.9-.945-3.121-.993l.534-2.501 1.738.372a.83.83 0 1 0 .83-.869.83.83 0 0 0-.744.468l-1.938-.41a.203.203 0 0 0-.153.028.186.186 0 0 0-.086.134l-.592 2.788c-1.24.038-2.358.41-3.17.992-.21-.2-.496-.324-.81-.324a1.163 1.163 0 0 0-.478 2.224c-.02.115-.029.23-.029.353 0 1.795 2.091 3.256 4.669 3.256 2.577 0 4.668-1.451 4.668-3.256 0-.114-.01-.238-.029-.353.401-.181.688-.592.688-1.069 0-.65-.525-1.165-1.165-1.165z" />
                                </svg>
                            </a>

                            <button onclick="copyLink('{{ route('class-details', $class->id) }}', this)"
                                class="social-btn copy" title="Copy Link">
                                <svg fill="currentColor" viewBox="0 0 16 16">
                                    <path
                                        d="M4.715 6.542 3.343 7.914a3 3 0 1 0 4.243 4.243l1.828-1.829A3 3 0 0 0 8.586 5.5L8 6.086a1.002 1.002 0 0 0-.154.199 2 2 0 0 1 .861 3.337L6.88 11.45a2 2 0 1 1-2.83-2.83l.793-.792a4.018 4.018 0 0 1-.128-1.287z" />
                                    <path
                                        d="M6.586 4.672A3 3 0 0 0 7.414 9.5l.775-.776a2 2 0 0 1-.896-3.346L9.12 3.55a2 2 0 1 1 2.83 2.83l-.793.792c.112.42.155.855.128 1.287l1.372-1.372a3 3 0 1 0-4.243-4.243L6.586 4.672z" />
                                </svg>
                            </button>
                        </div>
                        <div class="share-text">
                            {{ __('ms_lang.share_class_text') }}

                        </div>
                    </div>
                </div>
            </div>
        </div>

        @section('title')
            {{ $class->title }} - TalamizArena
        @endsection

        <!-- course details breadcrumb -->
        <div class="course-details-breadcrumb-1 bg_image rts-section-gap">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="single-course-left-align-wrapper">

                            <h3 class="suup-title">{{ $class->subject?->name }}</h3>
                            <h1 class="title">
                                {{ $class->title }}
                            </h1>


                            <div class="course-instructor mb-4">
                                <a href="{{ route('teacher-details', base64_encode($class->teacher?->id)) }}">
                                    <img src="{{ img_chk_exist($class->teacher?->img) }}" alt="Teacher image">
                                </a>

                                <a
                                    href="{{ route('teacher-details', parameters: base64_encode($class->teacher?->id)) }}">
                                    {{ $class->teacher->name }}
                                </a>

                                <div class="rating-area">
                                    <div>
                                        <span style="margin: 4px;">{{ $class->teacher?->rating ?: 0.0 }}</span>
                                        @for ($i = 0; $i < floor($class->teacher?->rating); $i++)
                                            <i class="fa-sharp fa-solid fa-star"></i>
                                        @endfor
                                        @for ($i = 5; $i > floor($class->teacher?->rating); $i--)
                                            <i class="fa-sharp fa-solid fa-star" style="color: gray;"></i>
                                        @endfor
                                    </div>

                                    <span>@lang('ms_lang.rates_of_students', ['rated' => $class->userRates?->count() ?: 0, 'total' => $class->userRates?->count() ?: 0])</span>
                                </div>
                            </div>
                        </div>

                        <div class="rating-area">

                            <div class="calender-area-stars">
                                <i class="fal fa-clock"></i>
                                <span>{{ parseDate($class->created_at)?->translatedFormat('M Y') }}</span>
                            </div>

                            <div class="students">
                                <i class="fal fa-globe"></i>
                                <span>@lang("ms_lang.{$class->language}_full")</span>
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
                                    {!! $class->lessonPlan?->objectives ?: $class->objectives !!}
                                </div>
                            </div>

                        </div>


                        <h5 class="title">@lang('ms_lang.subject_description')</h5>

                        {!! $class->short_description ?: __('ms_lang.no_data') !!}

                    </div>

                    <div class="course-content-wrapper-main">
                        @if ($class->type == 'package')
                            @foreach ($class->units->sortBy('order') as $unit)
                                <!-- course content accordion area -->
                                <div class="accordion mt--30" id="accordionExample{{ $loop->iteration }}">
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingOne">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapseOne{{ $loop->iteration }}"
                                                aria-expanded="true"
                                                aria-controls="collapseOne{{ $loop->iteration }}">
                                                <span>{{ $unit->title }}</span>
                                                <span>{{ __('ms_lang.minutes_lectures', ['lectures' => $unit->lesson_plans->count(), 'time' => $class->duration_minutes * $unit->lesson_plans->count()]) }}</span>
                                            </button>
                                        </h2>
                                        <div id="collapseOne{{ $loop->iteration }}"
                                            class="accordion-collapse collapse" aria-labelledby="headingOne"
                                            data-bs-parent="#accordionExample{{ $loop->iteration }}">
                                            <div class="accordion-body">

                                                {!! $unit->description ?: __('ms_lang.no_data') !!}

                                                @foreach ($unit->lesson_plans as $plan)
                                                    <div class="leso-one">
                                                        <a href="#" class="play-vedio-wrapper">
                                                            <div class="left">
                                                                <i class="fal fa-video-camera"></i>
                                                                <span>{{ $plan->title }}</span>
                                                            </div>
                                                            <div class="right">
                                                                @if ($class->enrollments->where('student_id', Auth::id())->count())
                                                                    <i class="fa fa-lock-open text-black ms-2"></i>
                                                                @else
                                                                    <i class="fa fa-lock text-danger ms-2"></i>
                                                                @endif
                                                            </div>
                                                        </a>

                                                        {!! $plan->objectives ?: __('ms_lang.no_data') !!}

                                                        @if ($class->enrollments->where('student_id', Auth::id())->count())
                                                            <div class="btns-flx">
                                                                <a href="{{ asset('uploads/' . $plan->file) }}"
                                                                    class="rts-btn text-dark btn-border d-block w-100"><i
                                                                        class="fal fa-file-download"></i>@lang('ms_lang.work_paper')</a>

                                                                @if ($plan->homework)
                                                                    <a href="/student/quizzes"
                                                                        class="rts-btn text-dark btn-border d-block w-100"><i
                                                                            class="fal fa-file-pen"></i>@lang('ms_lang.take_exam_and_get_250')
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        @endif


                                                    </div>
                                                @endforeach

                                            </div>
                                        </div>
                                    </div>



                                </div>
                                <!-- course content accordion area end -->
                            @endforeach
                        @else
                            <div class="accordion mt--30" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">
                                            <span>{{ $class->title }}</span>
                                            <span>{{ __('ms_lang.minutes_lectures', ['lectures' => 1, 'time' => $class->duration_minutes]) }}</span>
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show"
                                        aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">

                                            <div class="leso-one">
                                                <a href="#" class="play-vedio-wrapper">
                                                    <div class="left">
                                                        <i class="fal fa-video-camera"></i>
                                                        <span>{{ $class->lessonPlan?->title }}</span>
                                                    </div>
                                                    <div class="right">
                                                        @if ($class->enrollments->where('student_id', Auth::id())->count())
                                                            <i class="fa fa-lock-open text-black ms-2"></i>
                                                        @else
                                                            <i class="fa fa-lock text-danger ms-2"></i>
                                                        @endif
                                                    </div>
                                                </a>

                                                {!! $class->lessonPlan?->objectives ?: __('ms_lang.no_data') !!}

                                                @if ($class->enrollments->where('student_id', Auth::id())->count())
                                                    <div class="btns-flx">
                                                        @if ($class->lessonPlan?->file)
                                                            <a href="{{ asset('uploads/' . $class->lessonPlan->file) }}"
                                                                class="rts-btn text-dark btn-border d-block w-100"><i
                                                                    class="fal fa-file-download"></i>@lang('ms_lang.work_paper')</a>
                                                        @endif

                                                        @if ($class->lessonPlan?->homework)
                                                            <a href="/student/quizzes"
                                                                class="rts-btn text-dark btn-border d-block w-100"><i
                                                                    class="fal fa-file-pen"></i>@lang('ms_lang.take_exam_and_get_250')
                                                            </a>
                                                        @endif
                                                    </div>
                                                @endif


                                            </div>

                                        </div>
                                    </div>
                                </div>



                            </div>
                        @endif

                        <h5 class="title">@lang('ms_lang.know_ur_teacher')</h5>

                        <div class="single-inst mt--40">

                            <div class="single-instructor-area-details">
                                <a href="{{ route('teacher-details', parameters: base64_encode($class->teacher?->id)) }}"
                                    class="thumbnail">
                                    <img src="{{ img_chk_exist($class->teacher->img) }}" alt="instructor">
                                </a>
                                <div class="inner-instrustor-area">
                                    <a href="{{ route('teacher-details', base64_encode($class->teacher?->id)) }}">
                                        <h5 class="title">{{ $class->teacher->name }}</h5>
                                    </a>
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
                                            <span>{{ $class->teacher->classes->count() }} @lang('ms_lang.lessons')</span>
                                        </div>
                                        <div class="users-area">
                                            <i class="fal fa-graduation-cap"></i>
                                            <span>{{ $class->teacher->courses->count() ?: 0 }}
                                                @lang('ms_lang.courses')</span>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <p class="disc">
                                {!! $class->teacher->bio ?? '' !!}
                            </p>
                        </div>
                    </div>

                    <div class="blog-two">
                        <div class="">
                            <div class="d-flex align-items-center justify-content-between mb--30">

                                <h5 class="title text-end mb-0">@lang('ms_lang.related_classes')</h5>


                                <a
                                    href="{{ route('classes.index', [
                                        'filterSubjects[0]' => $class->subject->id,
                                        'filterGrades[0]' => $class->grade_level_id,
                                    ]) }}">
                                    @lang('ms_lang.show_all')</a>

                            </div>

                            {{-- ================================== --}}

                            <div class="owl-carousel custom-nav related-courses-slider courses-cards">
                                @foreach ($classes as $otherClass)
                                    <div class="it-slide">
                                        <div class="course-card">
                                            <a href="#">
                                                <div class="course-card-header">
                                                    <div class="course-card-header-img">
                                                        <a
                                                            href="{{ route('class-details', ['id' => $otherClass->id]) }}">
                                                            <img src="{{ img_chk_exist($otherClass->banner_path) }}"
                                                                alt="banner" loading="lazy" />
                                                        </a>
                                                    </div>

                                                    @if ($otherClass->discount_amount)
                                                        <div class="discount-box">
                                                            <p>
                                                                {{ round((100 * $otherClass->discount_amount) / $otherClass->price_per_student) }}%
                                                            </p>
                                                        </div>
                                                    @endif

                                                    <div class="course-card-header-overlay">
                                                        <div class="course-effort">
                                                            <span>{{ $otherClass->curriculum?->name }}</span>
                                                        </div>

                                                        <div class="course-effort">
                                                            <span>@lang("ms_lang.$otherClass->type")</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="course-card-content">
                                                    <p>{{ $otherClass->subject?->name }}</p>
                                                    <h6>{{ getLocalizedValue($otherClass->title) }}</h6>

                                                    <ul class="d-flex justify-content-start">
                                                        <li>
                                                            {{ $otherClass->available_spots }} @lang('ms_lang.seat') /
                                                            {{ $otherClass->max_students }} @lang('ms_lang.seats')
                                                        </li>

                                                        @if ($otherClass->type == 'package')
                                                            <li>
                                                                @lang('ms_lang.from_to_date', [
                                                                    'from' => parseDate($otherClass->start_date)?->translatedFormat('d') ?? '',
                                                                    'fromM' => parseDate($otherClass->start_date)?->translatedFormat('M') ?? '',
                                                                    'to' => parseDate($otherClass->end_date)?->translatedFormat('d') ?? '',
                                                                    'toM' => parseDate($otherClass->end_date)?->translatedFormat('M') ?? '',
                                                                ])
                                                            </li>
                                                        @else
                                                            <li>
                                                                @lang('ms_lang.in'):
                                                                {{ parseDate($otherClass->class_start_time)?->translatedFormat('d M') }}
                                                            </li>
                                                        @endif

                                                        <li>
                                                            {{ $otherClass->duration_minutes }}
                                                            {{ App::isLocale('ar') ? 'د' : 'm' }}
                                                        </li>
                                                    </ul>

                                                    <div class="course-content-bottom">
                                                        <div class="course-instructor">
                                                            <a
                                                                href="{{ route('teacher-details', base64_encode($otherClass->teacher?->id)) }}">
                                                                <img src="{{ img_chk_exist($otherClass->teacher?->img) }}"
                                                                    alt="{{ $otherClass->teacher?->name }} image" />
                                                            </a>

                                                            <span class="instructor-name">
                                                                <a
                                                                    href="{{ route('teacher-details', base64_encode($otherClass->teacher?->id)) }}">
                                                                    {{ $otherClass->teacher?->name ?? '' }}

                                                                </a>
                                                                <div class="rating-area">
                                                                    <i class="fa-sharp fa-solid fa-star"></i>
                                                                    <span>{{ $otherClass->rating ?: 0.0 }}</span>
                                                                </div>
                                                            </span>
                                                        </div>

                                                        <h4 class="course-price">
                                                            <span class="price">{{ $otherClass->price_per_student }}
                                                                <i class="sicon-sar"></i></span>
                                                            <img src="{{ asset('flags/SAR.png') }}" alt="SAR"
                                                                style="width: 20px; height: 20px;">
                                                        </h4>
                                                    </div>

                                                    @if (Auth::id() == $otherClass->teacher_id)
                                                        {{-- المعلم نفسه، لا تظهر زر --}}
                                                    @elseif ($otherClass->max_students == $otherClass->enrollments?->count())
                                                        <button disabled class="rts-btn w-100 text-center">
                                                            <i class="fal fa-globe"></i> @lang('ms_lang.no_seats')
                                                        </button>
                                                    @else
                                                        <a href="{{ route('class-details', ['id' => $otherClass->id]) }}"
                                                            class="rts-btn w-100 text-center">
                                                            {{-- <i class="fal fa-globe"></i> --}}
                                                            @lang('ms_lang.book_a_seat')
                                                        </a>
                                                    @endif
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            {{-- ================================= --}}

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
</div>
