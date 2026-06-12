<div class="col-12">



    @if($classes->count() > 0)
    <div class="d-flex align-items-center justify-content-between mb--30">
        <h5 class="title text-end mb-0">{{ __('ms_lang.Group Classes') }}</h5>
    </div>




    <div class="owl-carousel custom-nav related-courses-slider courses-cards col-12 ">
        @foreach ($classes as $class)
        <div class="it-slide">
            <div class="course-card">
                <a href="{{ route('class-details', ['id' => $class->id]) }}">
                    <div class="course-card-header">
                        <div class="course-card-header-img">
                            <img src="{{ img_chk_exist($class->banner_path) }}"  loading="lazy" />
                        </div>

                        @if ($class->discount_amount)
                        <div class="discount-box">
                            <p>{{ rand((100 * $class->discount_amount) / $class->price_per_student) }}% خصم</p>
                        </div>
                        @endif

                        <div class="course-card-header-overlay">
                            @if($class->curriculum?->name)
                            <div class="course-effort">
                                <span>
                                    {{$class->curriculum?->name}}
                                </span>
                            </div>
                            @endif

                            <div class="course-effort">
                                <span>@lang("ms_lang.$class->type")</span>
                            </div>
                        </div>
                    </div>

                    <div class="course-card-content">
                        <p>{{ $class->subject?->name }}</p>
                        @php
                        $title = $class->title;
                        if (is_array($title)) {
                        $title = $title[app()->getLocale()] ?? reset($title);
                        }
                        @endphp

                        <h6>{{ $title }}</h6>

                        @if ($class->type == 'package')
                        <ul>
                            <li>{{ $class->capacity }} @lang('ms_lang.seats')</li>
                            <li>
                                @lang('ms_lang.from_to_date', [
                                'from' => $class->class_start_time ? parseDate($class->class_start_time)->translatedFormat('d') : '',
                                'fromM' => $class->class_start_time ? parseDate($class->class_start_time)->translatedFormat('M') : '',
                                'to' => $class->class_end_time ? parseDate($class->class_end_time)->translatedFormat('d') : '',
                                'toM' => $class->class_end_time ? parseDate($class->class_end_time)->translatedFormat('M') : '',
                                ])
                            </li>
                            @if ($class->session_start_time)
                            <li>
                                @lang('ms_lang.lesson_time', [
                                'time' => parseDate($class->session_start_time)->translatedFormat('H:i A')
                                ])
                            </li>
                            @endif
                        </ul>
                        @endif

                        <div class="course-content-bottom">
                            <div class="course-instructor">
                                <img src="{{ img_chk_exist($class->teacher?->img) }}"
                                    alt="{{ $class->teacher->name ?? ''}}" />
                                <span class="instructor-name">
                                    {{ $class->teacher->name ?? '' }}
                                    <div class="rating-area">
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                        <span>{{ $class->teacher?->userAverageRating }}</span>
                                    </div>
                                </span>
                            </div>
                            <h4 class="course-price">
                                <span class="price">{{ $class->price_per_student }}
                                    <i class="sicon-sar"></i>
                       <img src="{{ asset('flags/SAR.png') }}" alt="SAR" style="width: 20px; height: 20px;">

                                    {{ __('ms_lang.monthly') }}</span>
                            </h4>
                        </div>

                        <a href="{{ route('class-details', ['id' => $class->id]) }}" class="rts-btn w-100 text-center">
                            <i class="fal fa-globe"></i> @lang('ms_lang.book_a_seat')
                        </a>
                    </div>
                </a>
            </div>
        </div>
        @endforeach
    </div>

    @endif


</div>
