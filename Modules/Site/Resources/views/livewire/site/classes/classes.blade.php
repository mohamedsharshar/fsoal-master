<div class="col-md-9">
    <div class="row g-3 courses-cards">
        @foreach ($packages as $packag)
            <div class="col-md-6 col-12">
                <div class="course-card">
                    <div class="course-card-header">
                        <div class="course-card-header-img">
                            <a href="{{ route('class-details', $packag->id) }}">
                                <img src="{{ img_chk_exist($packag->banner_path) }}" alt="{{ $packag->title }} banner"
                                    loading="lazy" />
                            </a>
                        </div>

                        @if ($packag->discount_amount)
                            <div class="discount-box">
                                <p>{{ rand((100 * $packag->discount_amount) / $packag->price_per_student) }}
                                    <img src="{{ asset('flags/SAR.png') }}" alt="SAR"
                                        style="width: 20px; height: 20px;">

                                </p>
                            </div>
                        @endif

                        <div class="course-card-header-overlay">
                            <div class="course-effort">
                                <span>{{ $packag->curriculum?->name }}</span>
                            </div>

                            <div class="course-effort">
                                <span>@lang("ms_lang.$packag->type")</span>
                            </div>
                        </div>
                    </div>
                    <div class="course-card-content">
                        <p>{{ $packag->subject->name }}</p>
                        <h6>{{ $packag->title }}</h6>

                        <ul>
                            <li>{{ $packag->capacity }} @lang('ms_lang.seats')</li>
                            <li>@lang('ms_lang.from_to_date', [
                                'from' => parseDate($packag->start_date)->format('d'),
                                'fromM' => __(parseDate($packag->start_date)->format('M')),
                                'to' => parseDate($packag->end_date)->format('d'),
                                'toM' => __(parseDate($packag->end_date)->format('M')),
                            ])</li>
                            <li>@lang('ms_lang.class_duration'): {{ $packag->duration_minutes }}
                                {{ App::isLocale('ar') ? 'د' : 'm' }}</li>
                        </ul>

                        <div class="course-content-bottom">
                            <div class="course-instructor">
                                <a href="{{ route('teacher-details', base64_encode($packag->teacher?->id)) }}">
                                    <img src="{{ img_chk_exist($packag->teacher->img) }}"
                                        alt="{{ $packag }} teacher image" />
                                </a>
                                <span class="instructor-name">
                                    <a href="{{ route('teacher-details', base64_encode($packag->teacher?->id)) }}">

                                        {{ $packag->teacher->name }}
                                    </a>

                                    <div class="rating-area">
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                        <span>{{ $packag->rating }}</span>
                                    </div>
                                </span>
                            </div>
                            <h4 class="course-price">
                                <span class="price">{{ $packag->price_per_student }}
                                    <img src="{{ asset('flags/SAR.png') }}" alt="SAR"
                                        style="width: 20px; height: 20px;">
                                    <i class="sicon-sar"></i></span>
                            </h4>
                        </div>
                        <a href="{{ route('class-details', $packag->id) }}" class="rts-btn w-100 text-center"><i
                                class="fal fa-globe"></i>
                            @lang('ms_lang.book_a_seat')
                        </a>
                    </div>

                </div>
            </div>
        @endforeach

        {{ $packages->links() }}

    </div>
</div>
