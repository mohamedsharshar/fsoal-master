@extends('site::layouts.master')

@section('title')
{{ __('ms_lang.foasol') }}
@endsection


@section('content')
<div class="banner-two-flow-1920 banner-two">
    <div class="owl-carousel main-banner">
        @foreach ($banners as $index => $banner)

        {{-- أول بانر فقط --}}
        @if ($index == 0)
        <div class="banner-area-one v-2 bg_image shape-move">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="banner-content-one">
                            <div class="inner">
                                {!! $banner->title !!}
                                <p class="disc">{!! $banner->description !!}</p>
                                <a href="{{ $banner->btn_link }}" class="rts-btn">{{ $banner->btn_title }} </a>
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
        <div class="banner-area-one v-2 shape-move" style="background: url({{ asset('modules/site/images/bg.png') }});">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 col-12">
                        <div class="banner-content">
                            {!! $banner->title !!}
                            <p class="disc">{!! $banner->description !!}</p>
                            <a href="{{ $banner->btn_link }}" class="rts-btn">{{ $banner->btn_title }}</a>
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





<!-- service area start -->
<div class="rts-service-area rts-section-gap no-mob">
    <div class="container">
        <div class="title-section">
            <h2>{{__('ms_lang.explore_most_popular_subjects')}}</h2>
        </div>

        <div class="row row-cols-md-4 row-cols-2 justify-content-center">
            @foreach ($subjects as $subject)
            <div class="col">
                <a href="programs.html" class="category-style-one">
                    <div class="icon-cat">
                        <img src="{{ $subject->getFirstMediaUrl('subject_images') }}" alt="{{ $subject->getTranslation('name', 'ar') }}" />
                    </div>
                    <h5 class="title">{{ $subject->getTranslation('name', 'ar') }}</h5>
                    <span>{{ $subject->getTranslation('description', 'ar') }}</span>
                </a>
            </div>
            @endforeach


            <div class="col-4 text-center">
                <a href="#" class="rts-btn btn-border text-dark dark-text w-100">استكشاف جميع المواضيع</a>
            </div>
        </div>
    </div>
</div>

<!-- instructor area start -->
<div class="instrustor-area rts-section-gap">
    <div class="container">
        <div class="title-section">
            <h2>نخبة من المعلمين المتميزين في مختلف المواد، واختر الأنسب لأسلوبك وطموحك الدراسي.</h2>
        </div>

        <div class="owl-carousel custom-nav teacher-slider">
            @foreach ($teachers as $teacher)
            <div class="ritem">
                <!-- single instrustor -->
                <div class="single-instructor">
                    <div class="thumbnail-img">
                        <a href="#" class="thumbnail">
                            <img src="{{ $teacher->getFirstMediaUrl('user_image') ?: GetDefaultProfileImage() }}" alt="instructor" />

                        </a>

                        <div class="rating-and-price">
                            <div class="rating-area"><span>4.5</span><i class="fa-sharp fa-solid fa-star"></i></div>
                        </div>
                    </div>
                    <a href="#">
                        <h5 class="title">{{ $teacher->name }}</h5>
                    </a>
                    <p>مدرس الرياضيات</p>
                    <div class="cdoxsss">
                        <div class="cdox">3 دورات</div>
                        <div class="cdox">15 متعلم</div>
                        <div class="cdox">المنهج السعودي</div>
                    </div>
                </div>
                <!-- single instrustor end -->
            </div>
            @endforeach
        </div>
    </div>
</div>
<!-- instructor area start -->

<div class="cards-add-area section-padding">
    <div class="container">
        <div class="title-section special-yellow">
            <h2> {{__('ms_lang.how_it_works')}}</h2>
        </div>

        <div class="row">
            @foreach ($how_it_works as $index => $row)
            <div class="col-md-4">
                <div class="work-card">
                    <span class="number {{ $index == 1 ? 'bg-warning' : ($index == 2 ? 'bg-danger' : '') }}">
                        {{ $index + 1 }}
                    </span>
                    <h2>{{ $row->title }}</h2>
                    <p>{{ $row->description }}</p>

                    @if ($index == 0)
                    <div class="sooop-age">
                        @foreach ($most_rated_teachers as $teacher)
                        <div class="age-card">
                            <img src="{{  $teacher->getFirstMediaUrl('user_image') ?: GetDefaultProfileImage() }}" alt="{{ $teacher->name }}" />
                            <div class="content">
                                <div class="rating-and-price">
                                    <div class="rating-area">
                                        <span>4.5</span>
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                    </div>
                                </div>
                                <h2>{{ $teacher->name }}</h2>
                                <p>{{ $teacher->about }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else

                    <img class="work-card-img" src="{{ $row->getFirstMediaUrl('how_it_works_image') }}" alt="{{ $row->title }}" />
                    @endif
                </div>
            </div>
            @endforeach
        </div>

    </div>
</div>

<section class="unlock-knowledge-section">
    <div class="content-container">
        <div class="title-section special-blue">
            <h2>الخدمات التي نقدمها</h2>
        </div>


        <ul class="category-list nav nav-tabs" id="myTab" role="tablist">
            @foreach ($services as $index => $service)
            <li class="nav-item" role="presentation">
                <button
                    class="category-item nav-link {{ $index == 0 ? 'active' : '' }}"
                    id="tab-{{ $index }}"
                    data-bs-toggle="tab"
                    data-bs-target="#content-{{ $index }}"
                    type="button"
                    role="tab"
                    aria-controls="content-{{ $index }}"
                    aria-selected="{{ $index == 0 ? 'true' : 'false' }}">
                    {{ $service->getTranslation('title', app()->getLocale()) }}
                </button>
            </li>
            @endforeach
        </ul>

        {{-- المحتوى --}}
        <div class="courses-cards tab-content mt--0 visible" id="myTabContent">
            @foreach ($services as $index => $service)
            <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}"
                id="content-{{ $index }}"
                role="tabpanel"
                aria-labelledby="tab-{{ $index }}">
                <div class="carousel-container">
                    <div class="str-content">
                        <div class="str-img">
                            @if ($service->link !=null)
                            <div class="video-box sal-animate" data-sal-delay="150" data-sal="slide-down" data-sal-duration="800">
                                <div class="inner">
                                    <div class="thumb">
                                        <img src="{{ asset('modules/site/images/sc3.png') }}" alt="About Image" />
                                        <a href="{{ $service->link }}" class="popup-icon video-popup-activation">
                                            <i class="icon-18"></i>
                                        </a>
                                    </div>
                                    <div class="loading-bar">
                                        <span></span>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <img src="{{ $service->getFirstMediaUrl('how_it_works_image') ?? asset('modules/site/images/default.png') }}" alt="{{ $service->getTranslation('title', app()->getLocale()) }}" />
                        </div>

                        <div class="content">


                            <p>{!! $service->getTranslation('description', app()->getLocale()) !!}</p>

                            <a href="log-in.html" class="rts-btn mt-3">الدورات التدريبية عبر الإنترنت</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>




<!--  section area -->
<div class="testimonials-area">
    <div class="content-container container">
        <div class="content-container container">
            <div class="title-section">
                <h2>ماذا يقول طلابنا عن المعلمين؟</h2>
                <h6>آراء حقيقية من طلابنا تساعدك على اختيار المعلم المناسب بثقة</h6>
            </div>
        </div>

        <div class="owl-carousel custom-nav testimonials-slider">

            @foreach ($testimonials as $testimonial)


            <div class="item-slide">
                <div class="single-testimonials-area-1">
                    <div class="feedback-author">
                        <img src="{{ asset('modules/site/images/f03.png') }}" alt="students-feedback" />
                        <div class="information">
                            <h5 class="title">{{ $testimonial->name }}</h5>
                            <span>{{ $testimonial->position }} </span>
                            <div class="stars-area">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <span>{{ $testimonial->rate }}</span>
                            </div>
                        </div>
                    </div>

                    <p class="disc">
                        {{ $testimonial->description }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>

        <div class="row justify-content-center mt--40">
            <div class="col-4 text-center">
                <a href="#" class="rts-btn btn-border text-dark dark-text w-100">استكشاف جميع المعلمين</a>
            </div>
        </div>
    </div>
</div>
<!--  section area -->

<div class="blog-two">
    <div class="container">
        <div class="title-section">
            <h2>الأكثر طلبًا بين الطلاب</h2>
        </div>

        <div class="owl-carousel custom-nav courses-slider courses-cards">
            <div class="it-slide">
                <div class="course-card">
                    <a href="course.html" title="">
                        <div class="course-card-header">
                            <div class="course-card-header-img"><img src="{{ asset('modules/site/images/courselong.jpg') }}" alt="" loading="lazy" /></div>

                            <div class="discount-box">
                                <p>25 % خصم</p>
                            </div>

                            <div class="course-card-header-overlay">
                                <div class="course-effort">
                                    <span>المنهج السعودي</span>
                                </div>

                                <div class="course-effort">
                                    <span>فصل جماعية</span>
                                </div>

                                <!--
                                        <div class="course-tags">
                                            <span class="course-tag-course">
                                                <div class="rating-area">
                                                    <i class="fa-sharp fa-solid fa-star"></i>
                                                    4.96<span> (672 المراجعات)</span>
                                                </div>
                                            </span>
                                        </div>-->
                            </div>
                        </div>
                        <div class="course-card-content">
                            <!--
                                    <ul>
                                        <li><img src="assets/images/users.png" /> فصل جماعي</li>
                                        <li><img src="assets/images/icon.png" /> الأعمار: ١١–١٤ سنة</li>
                                        <li><img src="assets/images/cake-christmas.png" /> ٣٠ د، ٥٢ أسبوع، ١/أسبوع</li>
                                    </ul>-->

                            <p>علم فيزياء</p>
                            <h6>الفيزياء العامة | فيز 1103 النظري والعملي</h6>

                            <ul>
                                <li>20 مقعد</li>
                                <li>من ٢٩ يوليو الي ٣١ يوليو</li>
                                <li>موعد الحصص الساعه ٨ م</li>
                            </ul>

                            <div class="course-content-bottom">
                                <div class="course-instructor">
                                    <img src="{{ asset('modules/site/images/team02.jpg') }}" alt="" />
                                    <span class="instructor-name">
                                        محمد العمري

                                        <div class="rating-area">
                                            <i class="fa-sharp fa-solid fa-star"></i>
                                            <span>4.5</span>
                                        </div>
                                    </span>
                                </div>
                                <h4 class="course-price">
                                    <span class="price">75 <img src="{{ asset('modules/site/images/riyal.png') }}" /> شهرياً </span>
                                    <!--
                                            <span class="old-price">2500 <img src="assets/images/red_riyal.png" /> </span>
											-->
                                </h4>
                            </div>
                            <a href="#" class="rts-btn w-100 text-center">احجز مقعدك</a>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <div class="row justify-content-center mt--40">
            <div class="col-4 text-center">
                <a href="#" class="rts-btn btn-border text-dark dark-text w-100">عرض الكل</a>
            </div>
        </div>
    </div>
</div>

<!--  section area -->
<div class="ctas-area section-padding">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-12">
                <div class="jon-card">
                    <div class="content">
                        <h2>انضم الآن لبدء التعلم</h2>
                        <p>تعلم من مدرسينا ذوي الجودة العالية!</p>
                        <a href="courses.html" class="rts-btn">ابدا الان </a>
                    </div>
                    <div class="jon-image">
                        <img src="{{ asset('modules/site/images/cs5.png') }}" alt="" />
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-12">
                <div class="jon-card">
                    <div class="content">
                        <h2>كن مدرسا</h2>
                        <p>علم آلاف الطلاب واكسب المال!</p>
                        <a href="becomeateacher.html" class="rts-btn">ابدا الان </a>
                    </div>
                    <div class="jon-image">
                        <img src="{{ asset('modules/site/images/cs6.png') }}" alt="" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('js')
@endsection
