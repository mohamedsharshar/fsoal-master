<!--  section area -->
<div class="testimonials-area p-0">

    @if(count($reviews)> 0)
    <h5 class="title text-end">@lang('ms_lang.students_reviews')</h5>
    <div class="owl-carousel custom-nav testimonials-slider-two">
        @foreach ($reviews as $review)
            <div class="item-slide">
                <div class="single-testimonials-area-1">
                    <div class="feedback-author">
                        <img src="{{ img_chk_exist($review->author->img) }}" alt="{{ $review->author->name }} image" />
                        <div class="information">
                            <h5 class="title">{{ $review->author->name }}</h5>
                            <span>{{ $review->about }}</span>
                            <div class="stars-area">
                                @for ($i = 0; $i < $review->rates?->count(); $i++)
                                    <i class="fa-solid fa-star"></i>
                                @endfor
                                <span>{{ $review->rate }}</span>
                            </div>
                        </div>
                    </div>

                    <p class="disc">
                        {{ $review->comment }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>
    @endif
</div>
<!--  section area -->
