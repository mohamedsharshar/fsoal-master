<div>




<div class="banner-two-flow-1920 banner-two col-12">
    <div class="owl-carousel main-banner col-12">
        @foreach ($banners as $index => $banner)

        {{-- أول بانر فقط --}}
        @if ($index == 0)
        <div class="banner-area-one v-2 bg_image shape-move ">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="banner-content-one">
                            <div class="inner">
                                {!! $banner->title !!}
                                <p class="disc">{!! $banner->description !!}</p>

                              @if(!auth()->check())
                                <a href="{{ $banner->btn_link }}" class="rts-btn"
                                  data-bs-toggle="modal" data-bs-target="#becomeateacher">
                                  {{ $banner->btn_title }} </a>
                               @endif

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <ul class="shape-group shape-image">
                @foreach ($banner->getMedia('banner_shape') as $sIndex => $media)
                <li class="shape-{{ $sIndex+1 }} shape">
                    <img src="{{ $media->getUrl() }}" alt="banner image">
                </li>
                @endforeach
            </ul>
        </div>
        @endif


        @if ($index > 0)
        <div class="banner-area-one v-2 shape-move col-12" style="background: url({{ asset('modules/site/images/bg.png') }});">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 col-12">
                        <div class="banner-content">
                            {!! $banner->title !!}
                            <p class="disc">{!! $banner->description !!}</p>

                            @if(!auth()->check())
                            <a href="{{ $banner->btn_link }}" class="rts-btn"
                              data-bs-toggle="modal" data-bs-target="#becomeateacher">
                              {{ $banner->btn_title }}</a>
                            @endif

                        </div>
                    </div>

                    <div class="col-md-6 col-12">
                        <div class="banner-img">
                            @if($index ==2)
                            <div class="img-group">
                                <div class="on-img">
                                    <img src="{{ $banner->getFirstMediaUrl('banner') }}" alt="" />
                                </div>
                                <div class="tw-img">
                                    @foreach ($banner->getMedia('banner_shape') as $media)
                                    <img src="{{ $media->getUrl() ?: asset('modules/site/images/dots.png') }}" data-speed="0.06" alt="banner shape" />
                                    @endforeach

                                </div>
                            </div>
                            @endif

                            @if ($index == 1)
                            <div class="img">
                                <img src="{{ $banner->getFirstMediaUrl('banner') }}" alt="banner main" />
                            </div>
                            <div class="shape-groupa shape-image">
                                @foreach ($banner->getMedia('banner_shape') as $media)
                                <img class="shape" src="{{ $media->getUrl() ?: asset('modules/site/images/dots.png') }}" data-speed="0.06" alt="banner shape" />
                                @endforeach
                            </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        @endforeach
    </div>

</div>






</div>
