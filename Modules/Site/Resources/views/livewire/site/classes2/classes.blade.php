<div class="col-md-9">
    <div class="row g-3 courses-cards">

        @foreach ($packages as $packag)
            <div class="col-md-6 col-12">
                <div class="course-card">
                    <a href="{{ route('class-details', $packag->id) }}" title="{{ $packag->title }}">
                        <div class="course-card-header">
                            <div class="course-card-header-img"><img src="{{ img_chk_exist($packag->banner_path) }}" alt="{{ $packag->title }} banner"
                                    loading="lazy" /></div>

                            @if ($packag->discount_amount)
                                <div class="discount-box">
                                    <p>{{ rand(100 * $packag->discount_amount / $packag->price_per_student) }}</p>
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
                                    'toM' => __(parseDate($packag->end_date)->format('M'))
                                ])</li>
                                <li>@lang('ms_lang.lesson_time', ['time' => parseDate($packag->session_start_time)->format('H:i A')])</li>
                            </ul>

                            <div class="course-content-bottom">
                                <div class="course-instructor">
                                    <img src="{{ img_chk_exist($packag->teacher->img) }}" alt="{{ $packag }} teacher image" />
                                    <span class="instructor-name">
                                        {{ $packag->teacher->name }}

                                        <div class="rating-area">
                                            <i class="fa-sharp fa-solid fa-star"></i>
                                            <span>{{ $packag->rating }}</span>
                                        </div>
                                    </span>
                                </div>
                                <h4 class="course-price">
                                    <span class="price">{{ $packag->price_per_student }} <i class="sicon-sar"></i></span>
                                </h4>
                            </div>
                            <a href="{{ route('class-details', $packag->id) }}" class="rts-btn w-100 text-center"><i class="fal fa-globe"></i>
                                @lang('ms_lang.book_a_seat')
                            </a>
                        </div>
                    </a>
                </div>
            </div>
        @endforeach

        {{ $packages->links() }}

    </div>
</div>
