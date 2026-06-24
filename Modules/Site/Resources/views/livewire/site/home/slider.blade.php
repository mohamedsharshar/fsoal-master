<div class="banner-two-flow-1920 banner-two">
    <div class="owl-carousel main-banner">
        @foreach ($banners as $index => $banner)
            <div class="banner-area-one v-2 shape-move"
                 style="background: url({{ asset('modules/site/images/bg.png') }});">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-6 col-12">
                            <div class="banner-content">
                                {!! $banner->title !!}
                                <p class="disc">{!! $banner->description !!}</p>

                                @if (!auth()->check())
                                    <a href="{{ $index == 0 ? route('student_signup') : ($index == 1 ? route('teacher_signup') : route('parent_signup')) }}" class="rts-btn">
                                         {{ $banner->btn_title }}
                                    </a>
                                @else
                                    <a href="{{ $banner->btn_link }}" class="rts-btn">
                                         {{ $banner->btn_title }}
                                    </a>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6 col-12">
                            <div class="banner-img">
                                <div class="img">
                                    <img src="{{ $banner->getFirstMediaUrl('banner') }}" alt="banner main" />
                                </div>
                                <div class="shape-groupa shape-image">
                                    @foreach ($banner->getMedia('banner_shape') as $media)
                                        <img class="shape"
                                             src="{{ $media->getUrl() ?: asset('modules/site/images/dots.png') }}"
                                             data-speed="0.06" alt="banner shape" />
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
