@extends('site::layouts.master')

@section('title')
{{ __('ms_lang.foasol') }}
@endsection


@section('content')
<div class="banner-two-flow-1920 banner-two">
    <div class="owl-carousel main-banner">
        <div class="banner-area-one v-2 bg_image shape-move">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="banner-content-one">
                            <div class="inner">
                                <h2 class="title-banner mb--30">
                                    أفضل مكان
                                </h2>
                                <h2 class="title-banner mb--90"><span class="blue-span">للتعلم</span> و <span class="yellow-span">اللعب</span></h2>
                                <h2 class="title-banner">
                                    للأطفال
                                </h2>
                                <p class="disc">اكتشف الآلاف من أنشطة التعلم المرح والتفاعلية لدعم عملية النمو والتعلم لطفلك.</p>

                                <a href="courses.html" class="rts-btn">ابدا الان </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <ul class="shape-group shape-image">
                <li class="shape-1 uni-animation-spin">
                    <img src="{{ asset('modules/site/images/elment.png') }}" />
                </li>
                <li class="shape-2 shape">
                    <img src="{{ asset('modules/site/images/Element6.png') }}" />
                </li>

                <li class="shape-3 shape">
                    <img src="{{ asset('modules/site/images/Element4.png') }}" />
                </li>

                <li class="shape-4 shape" data-speed="0.09">
                    <img src="{{ asset('modules/site/images/Element8.png') }}" />
                </li>

                <li class="shape-5 shape">
                    <img src="{{ asset('modules/site/images/Element7.png') }}" />
                </li>

                <li class="shape-6 shape" data-speed="0.06">
                    <img src="{{ asset('modules/site/images/Element5.png') }}" />
                </li>

                <li class="shape-7 shape" data-speed="0.07">
                    <img src="{{ asset('modules/site/images/Dot1.png') }}" />
                </li>

                <li class="shape-8 shape" data-speed="0.04">
                    <img src="{{ asset('modules/site/images/Dot2.png') }}" />
                </li>

                <li class="shape-9 shape">
                    <img src="{{ asset('modules/site/images/1.png') }}" />
                </li>

                <li class="shape-10 shape">
                    <img src="{{ asset('modules/site/images/2.png') }}" />
                </li>

                <li class="shape-11 shape">
                    <img src="{{ asset('modules/site/images/3.png') }}" />
                </li>

                <li class="shape-12 shape">
                    <img src="{{ asset('modules/site/images/4.png') }}" />
                </li>

                <li class="shape-13 shape">
                    <img src="{{ asset('modules/site/images/5.png') }}" />
                </li>
            </ul>
        </div>

        <div class="banner-area-one v-2 shape-move" style="background: url({{ asset('modules/site/images/bg.png') }});">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 col-12">
                        <div class="banner-content">
                            <h2>انضم إلى معلمي <span class="text-blue"> تلاميذ ارينا </span> وابدأ بتأثيرك الحقيقي في تعليم الطلاب</h2>
                            <p>شارك شغفك بالتدريس، وقدّم دروسك المباشرة لآلاف الطلاب في العالم العربي – من أي مكان وبمرونة تامة.</p>
                            <a href="" class="rts-btn">اصبح مدرسا</a>
                        </div>
                    </div>

                    <div class="col-md-6 col-12">
                        <div class="banner-img">
                            <div class="img">
                                <img src="{{ asset('modules/site/images/banner2.jpg') }}" alt="" />
                            </div>

                            <div class="shape-groupa shape-image">
                                <img class="shape" src="{{ asset('modules/site/images/dots.png') }}" data-speed="0.06" alt="" />
                                <img class="shape" src="{{ asset('modules/site/images/circle.png') }}" data-speed="0.04" alt="" />
                                <img class="shape" src="{{ asset('modules/site/images/ddot.png') }}" data-speed="0.02" alt="" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="banner-area-one v-2 shape-move" style="background: url({{ asset('modules/site/images/bg.png') }});">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 col-12">
                        <div class="banner-content">
                            <h2 class="text-blue">لأن مستقبلهم يبدأ من اختيارك</h2>
                            <p>علّم أبناءك بثقة مع نخبة من المعلمين الموثوقين، وكن حاضرًا في رحلتهم التعليمية لحظة بلحظة.</p>
                            <a href="" class="rts-btn">سجل كولي أمر</a>
                        </div>
                    </div>

                    <div class="col-md-6 col-12">
                        <div class="banner-img">
                            <div class="img-group">
                                <div class="on-img">
                                    <img src="{{ asset('modules/site/images/ban1.png') }}" alt="" />
                                </div>
                                <div class="tw-img">
                                    <img src="{{ asset('modules/site/images/ban2.jpg') }}" alt="" />
                                    <img src="{{ asset('modules/site/images/ban3.jpg') }}" alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="rts-service-area rts-section-gap no-mob">
    <div class="container">
        <div class="title-section">
            <h2>استكشف موادنا الأكثر شعبية التي يدرسها معلمو الخبراء من جميع أنحاء العالم</h2>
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
                            <img src="{{ asset('modules/site/images/cs6.png') }}" alt="instructor" />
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
            <h2>كيف تعمل Talamiz Arena</h2>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="work-card">
                    <span class="number">1 </span>
                    <h2>البحث عن مدرس</h2>
                    <p>سنوصلك بمدرس يحفزك و يلهمك</p>

                    <div class="sooop-age">
                        <div class="age-card">
                            <img src="{{ asset('modules/site/images/team02.jpg') }}" alt="" />
                            <div class="content">
                                <div class="rating-and-price">
                                    <div class="rating-area"><span>4.5</span><i class="fa-sharp fa-solid fa-star"></i></div>
                                </div>

                                <h2>محمد العتيبي</h2>
                                <p>يدرس مادة اللغه العربيه و شريعه يدرس المنهج السعودي يتحدث العربيه و الانجليزيه يدرس من الصف الاول الي الخامس</p>
                            </div>
                        </div>

                        <div class="age-card">
                            <img src="{{ asset('modules/site/images/team02.jpg') }}" alt="" />
                            <div class="content">
                                <div class="rating-and-price">
                                    <div class="rating-area"><span>4.5</span><i class="fa-sharp fa-solid fa-star"></i></div>
                                </div>

                                <h2>محمد العتيبي</h2>
                                <p>يدرس مادة اللغه العربيه و شريعه يدرس المنهج السعودي يتحدث العربيه و الانجليزيه يدرس من الصف الاول الي الخامس</p>
                            </div>
                        </div>

                        <div class="age-card">
                            <img src="{{ asset('modules/site/images/team02.jpg') }}" alt="" />
                            <div class="content">
                                <div class="rating-and-price">
                                    <div class="rating-area"><span>4.5</span><i class="fa-sharp fa-solid fa-star"></i></div>
                                </div>

                                <h2>محمد العتيبي</h2>
                                <p>يدرس مادة اللغه العربيه و شريعه يدرس المنهج السعودي يتحدث العربيه و الانجليزيه يدرس من الصف الاول الي الخامس</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="work-card">
                    <span class="number bg-warning">2 </span>
                    <h2>ابدأ الدراسة</h2>
                    <p>.سيرشدك مدرّسك خلال الدرس الأول وسيساعدك على التخطيط لخطواتك التالية</p>
                    <img class="work-card-img" src="{{ asset('modules/site/images/work2.jpg') }}" alt="" />
                </div>
            </div>

            <div class="col-md-4">
                <div class="work-card">
                    <span class="number bg-danger">3 </span>
                    <h2>تحدث. اقرأ. أكتب. كرر</h2>
                    <p>اختر عدد الدروس التي تريد أن تأخذها كل أسبوع واستعد لتحقيق أهدافك</p>
                    <img class="work-card-img" src="{{ asset('modules/site/images/work3.png') }}" alt="" />
                </div>
            </div>
        </div>
    </div>
</div>

<section class="unlock-knowledge-section">
    <div class="content-container">
        <div class="title-section special-blue">
            <h2>الخدمات التي نقدمها</h2>
        </div>

        <ul class="category-list nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="category-item nav-link active" id="one-tab" data-bs-toggle="tab" data-bs-target="#one" type="button" role="tab" aria-controls="one" aria-selected="true">الدورات التدريبية عبر الإنترنت</button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="category-item nav-link" id="two-tab" data-bs-toggle="tab" data-bs-target="#two" type="button" role="tab" aria-controls="two" aria-selected="false">جلسات مباشره 1 علي 1</button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link category-item" id="three-tab" data-bs-toggle="tab" data-bs-target="#three" type="button" role="tab" aria-controls="three" aria-selected="false">فصول جماعية</button>
            </li>
        </ul>

        <div class="courses-cards tab-content mt--0 visible" id="myTabContent">
            <div class="tab-pane fade show active" id="one" role="tabpanel" aria-labelledby="one-tab">
                <div class="carousel-container">
                    <div class="str-content">
                        <div class="str-img">
                            <img src="{{ asset('modules/site/images/str1.png') }}" alt="" />
                        </div>

                        <div class="content">
                            <h2>
                                لدينا أفضل الدورات التدريبية عبر الإنترنت في مكان واحد مع مدرسين خبراء
                            </h2>

                            <ul>
                                <li>الشهادة متوفرة مع الدورات.</li>
                                <li>اختبار تدريبي كامل مع شروح متضمنة!</li>
                                <li>الأصول القابلة للتنزيل المتوفرة في الدورة التدريبية</li>
                                <li>يتوفر دعم المعلم على مدار 24 ساعة طوال أيام الأسبوع</li>
                            </ul>

                            <a href="log-in.html" class="rts-btn mt-3">الدورات التدريبية عبر الإنترنت</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="two" role="tabpanel" aria-labelledby="two-tab">
                <div class="carousel-container">

                    <div class="str-content">
                        <div class="str-img">
                            <img src="{{ asset('modules/site/images/frame2.png') }}" alt="" />
                        </div>

                        <div class="content">
                            <h2>
                                شبكة منسقة للغاية من المعلمين العالميين لتلبية احتياجات التعلم الشخصية الخاصة بك
                            </h2>

                            <ul>
                                <li>جلسات تفاعلية فردية</li>
                                <li>توقيتات مرنة</li>
                                <li>السبورة البيضاء والتسجيل ومشاركة الشاشة</li>
                                <li>تتبع التقدم الفردي</li>
                            </ul>

                            <a href="log-in.html" class="rts-btn mt-3">الدورات التدريبية عبر الإنترنت</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="three" role="tabpanel" aria-labelledby="three-tab">
                <div class="carousel-container shape-move">


                    <ul class="shape-group shape-image">
                        <li class="shape-1 shape" data-speed="0.02">
                            <img src="{{ asset('modules/site/images/001.png') }}" alt="Shape" />
                        </li>
                        <li class="shape-2 shape" data-speed="0.03">
                            <img src="{{ asset('modules/site/images/002.png') }}" alt="Shape" />
                        </li>
                        <li class="shape-3 shape" data-speed="0.04">
                            <img src="{{ asset('modules/site/images/003.png') }}" alt="Shape" />
                        </li>
                    </ul>



                    <div class="str-content">


                        <div class="str-img">
                            <div class="video-box sal-animate" data-sal-delay="150" data-sal="slide-down" data-sal-duration="800">
                                <div class="inner">
                                    <div class="thumb">
                                        <img src="{{ asset('modules/site/images/sc3.png') }}" alt="About Image" />
                                        <a href="https://www.youtube.com/watch?v=PICj5tr9hcc" class="popup-icon video-popup-activation">
                                            <i class="icon-18"></i>
                                        </a>
                                    </div>
                                    <div class="loading-bar">
                                        <span></span>
                                        <span></span>
                                    </div>
                                </div>
                            </div>

                            <img src="{{ asset('modules/site/images/boy.jpg') }}" alt="" />
                        </div>


                        <div class="content">
                            <h2>
                                استفد من الجلسات الجماعية التفاعلية والتفاعلية التي صممها ويقودها مدرسون ذوو خبرة
                            </h2>

                            <ul>
                                <li>زيادة التعاون</li>
                                <li>التواصل مع المجتمع العالمي</li>
                                <li>التفاعل والدعم بين نظير</li>
                                <li>التعرض للثقافات ووجهات النظر المتنوعة</li>
                            </ul>

                            <a href="log-in.html" class="rts-btn mt-3">الدورات التدريبية عبر الإنترنت</a>
                        </div>
                    </div>
                </div>
            </div>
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
            <div class="item-slide">
                <div class="single-testimonials-area-1">
                    <div class="feedback-author">
                        <img src="{{ asset('modules/site/images/f03.png') }}" alt="students-feedback" />
                        <div class="information">
                            <h5 class="title">مازن السعيد</h5>
                            <span> طالب في الصف الثالث الثانوي</span>
                            <div class="stars-area">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <span>4.5</span>
                            </div>
                        </div>
                    </div>

                    <p class="disc">
                        الأستاذ عبدالعزيز كان رائع جدًا! شرح الدروس بطريقة مبسطة وساعدني أفهم الرياضيات لأول مرة بدون تعقيد. كنت دائمًا أكره المادة، لكن الحصص معه كانت ممتعة وخلتني أتحسن في درجاتي بسرعة!
                    </p>
                </div>
            </div>
            <div class="item-slide">
                <div class="single-testimonials-area-1">
                    <div class="feedback-author">
                        <img src="{{ asset('modules/site/images/f04.png') }}" alt="students-feedback" />
                        <div class="information">
                            <h5 class="title">مراد بوطيب</h5>
                            <span> طالب في الصف الثالث الثانوي</span>
                            <div class="stars-area">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <span>4.5</span>
                            </div>
                        </div>
                    </div>

                    <p class="disc">
                        الأستاذ عبدالعزيز كان رائع جدًا! شرح الدروس بطريقة مبسطة وساعدني أفهم الرياضيات لأول مرة بدون تعقيد. كنت دائمًا أكره المادة، لكن الحصص معه كانت ممتعة وخلتني أتحسن في درجاتي بسرعة!
                    </p>
                </div>
            </div>
            <div class="item-slide">
                <div class="single-testimonials-area-1">
                    <div class="feedback-author">
                        <img src="{{ asset('modules/site/images/f05.png') }}" alt="students-feedback" />
                        <div class="information">
                            <h5 class="title">سالم موسي</h5>
                            <span> طالب في الصف الثالث الثانوي</span>
                            <div class="stars-area">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <span>4.5</span>
                            </div>
                        </div>
                    </div>

                    <p class="disc">
                        الأستاذ عبدالعزيز كان رائع جدًا! شرح الدروس بطريقة مبسطة وساعدني أفهم الرياضيات لأول مرة بدون تعقيد. كنت دائمًا أكره المادة، لكن الحصص معه كانت ممتعة وخلتني أتحسن في درجاتي بسرعة!
                    </p>
                </div>
            </div>
            <div class="item-slide">
                <div class="single-testimonials-area-1">
                    <div class="feedback-author">
                        <img src="{{ asset('modules/site/images/f06.png') }}" alt="students-feedback" />
                        <div class="information">
                            <h5 class="title">عبدالمجيد عبدالله</h5>
                            <span> طالب في الصف الثالث الثانوي</span>
                            <div class="stars-area">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <span>4.5</span>
                            </div>
                        </div>
                    </div>

                    <p class="disc">
                        الأستاذ عبدالعزيز كان رائع جدًا! شرح الدروس بطريقة مبسطة وساعدني أفهم الرياضيات لأول مرة بدون تعقيد. كنت دائمًا أكره المادة، لكن الحصص معه كانت ممتعة وخلتني أتحسن في درجاتي بسرعة!
                    </p>
                </div>
            </div>

            <div class="item-slide">
                <div class="single-testimonials-area-1">
                    <div class="feedback-author">
                        <img src="{{ asset('modules/site/images/f07.png') }}" alt="students-feedback" />
                        <div class="information">
                            <h5 class="title">انس حسان</h5>
                            <span> طالب في الصف الثالث الثانوي</span>
                            <div class="stars-area">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>

                                <span>4.5</span>
                            </div>
                        </div>
                    </div>

                    <p class="disc">
                        الأستاذ عبدالعزيز كان رائع جدًا! شرح الدروس بطريقة مبسطة وساعدني أفهم الرياضيات لأول مرة بدون تعقيد. كنت دائمًا أكره المادة، لكن الحصص معه كانت ممتعة وخلتني أتحسن في درجاتي بسرعة!
                    </p>
                </div>
            </div>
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
