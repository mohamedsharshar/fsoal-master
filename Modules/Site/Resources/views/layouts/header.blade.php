<header class="header-one v-2 header--sticky">
    {{-- --}}
    -------------
    @if(Auth::check())
        {{ Auth::user()->id }}
    @endif
    @if(Auth::guard('teacher')->check())
        {{ Auth::guard('teacher')->user()->id }}
    @endif
    @if(Auth::guard('student')->check())
        {{ Auth::guard('student')->user()->id }}
    @endif
    -------------
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="header-one-wrapper">
                    <div class="left-side-header">
                        <a href="index.html" class="logo-area">
                            <img src="{{ asset('site/assets/images/logo.png') }}" alt="logo" />
                        </a>

                        <div class="main-nav-one">
                            <nav>
                                <ul>
                                    <li>
                                        <a class="nav-link" href="">فصول المجموعة</a>
                                    </li>

                                    <li>
                                        <a class="nav-link" href="">ابحث عن معلم</a>
                                    </li>

                                    <li>
                                        <a class="nav-link" href="">منتدي</a>
                                    </li>

                                    <li>
                                        <a class="nav-link" href="">خطط الاشتراك</a>
                                    </li>

                                    <li>
                                        <a class="nav-link" href="">تعرف علينا</a>
                                    </li>

                                    <li>
                                        <a class="nav-link" href="">تواصل معنا</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="header-right-area-one">
                        <div class="actions-area">

                            {{-- ==============btn login======================== --}}

                            <div class="buttons-area">
                                <a href="log-in.html" class="riyal-icon"><i class="fal fa-globe"></i><img
                                        src="{{ asset('site/assets/images/riyal.png') }}" alt="" /></a>

                                @if (Auth::guard('student')->check())
                                    <div class="dropdown">
                                        <button class="rts-btn dropdown-toggle" type="button" id="studentDropdown"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fal fa-user"></i> {{ Auth::guard('student')->user()->name }}
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="studentDropdown">
                                            <li><a class="dropdown-item" href="{{ route('home') }}"><i
                                                        class="fal fa-tachometer-alt"></i> لوحة التحكم</a></li>
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li>
                                            <li><a class="dropdown-item" href="{{ route('logout') }}"><i
                                                        class="fal fa-sign-out-alt"></i> تسجيل خروج</a></li>
                                            </li>
                                        </ul>
                                    </div>
                                @elseif(Auth::guard('teacher')->check())
                                    <div class="dropdown">
                                        <button class="rts-btn dropdown-toggle" type="button" id="teacherDropdown"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fal fa-chalkboard-teacher"></i>
                                            {{ Auth::guard('teacher')->user()->name }}
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="teacherDropdown">
                                            <li><a class="dropdown-item" href="{{ route('home') }}"><i
                                                        class="fal fa-tachometer-alt"></i> لوحة التحكم</a></li>
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li>
                                            <li><a class="dropdown-item" href="{{ route('logout') }}"><i
                                                        class="fal fa-sign-out-alt"></i> تسجيل خروج</a></li>
                                            </li>
                                        </ul>
                                    </div>
                                @elseif(Auth::guard('parent')->check())
                                    <div class="dropdown">
                                        <button class="rts-btn dropdown-toggle" type="button" id="parentDropdown"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fal fa-users"></i> {{ Auth::guard('parent')->user()->name }}
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="parentDropdown">
                                            <li><a class="dropdown-item" href="{{ route('home') }}"><i
                                                        class="fal fa-tachometer-alt"></i> لوحة التحكم</a></li>
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li><a class="dropdown-item" href="{{ route('logout') }}"><i
                                                        class="fal fa-sign-out-alt"></i> تسجيل خروج</a></li>
                                        </ul>
                                    </div>
                                @else
                                    {{-- <a href="becomeateacher.html" class="rts-btn btn-border">اصبح مدرساً</a> --}}
                                    <a href="{{ route('register_signup') }}" class="rts-btn btn-border">اصبح مدرساً</a>
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#becomeateacher"
                                        class="rts-btn">تسجيل الدخول</a>
                                @endif
                            </div>

                            {{-- ==================end btn ====================== --}}

                            <div class="menu-btn no-desk" id="menu-btn2">
                                <svg width="20" height="16" viewBox="0 0 20 16" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect y="14" width="20" height="2" fill="#1F1F25"></rect>
                                    <rect y="7" width="20" height="2" fill="#1F1F25"></rect>
                                    <rect width="20" height="2" fill="#1F1F25"></rect>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- ======================================================================================================== --}}
{{-- ======================================================================================================== --}}
{{-- ======================================================================================================== --}}
{{-- ======================================================================================================== --}}
<!-- header -->

<!-- Modal -->
{{-- @guest --}}
<div class="modal fade looog-modal" id="becomeateacher" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header d-block">
                <h5 class="modal-title" id="exampleModalLabel">قم بالتسجيل في تلاميذ ارينا</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-5 row-cols-md-2 row-cols-2 justify-content-center modal-rub">
                    <div class="col">
                        <div class="log-card" data-bs-toggle="modal" data-bs-target="#teacher-login"
                            data-bs-dismiss="#becomeateacher" aria-label="Close">
                            <div class="log-img">
                                <img src="{{ asset('site/assets/images/teacher.gif') }}" alt="" />
                            </div>
                            <h3>المعلم</h3>
                        </div>
                    </div>

                    <div class="col">
                        <div class="log-card" data-bs-toggle="modal" data-bs-target="#student-login"
                            data-bs-dismiss="#becomeateacher" aria-label="Close">
                            <div class="log-img">
                                <img src="{{ asset('site/assets/images/student.gif') }}" alt="" />
                            </div>
                            <h3>الطلاب</h3>
                        </div>
                    </div>

                    <div class="col">
                        <div class="log-card mb-0" data-bs-toggle="modal" data-bs-target="#parents-login"
                            data-bs-dismiss="#becomeateacher" aria-label="Close">
                            <div class="log-img">
                                <img src="{{ asset('site/assets/images/family.gif') }}" alt="" />
                            </div>
                            <h3>اولياء الامور</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- @endguest --}}



{{-- ===============================teacher login ============================================ --}}

<!-- Modal -->
<div class="modal fade looog-modal" id="teacher-login" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">


            {{-- ========================form ==== --}}
            <livewire:auth::site.teacher-login />
            {{-- ============end form ============ --}}



        </div>
    </div>
</div>
{{-- ===============================end teacher login ============================================ --}}



{{-- ==================================techer register================================================ --}}
{{-- ========================================end teacher register====================================== --}}
{{-- ========================================otp for teacher register============================== --}}

<!-- Modal -->
<div class="modal fade otp-modal" id="teacher-otp-modal" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            {{-- ========================form ==== --}}
            <livewire:auth::site.teacher-register-otp />
            {{-- ============end form ============ --}}



        </div>
    </div>
</div>


{{-- =========================================end otp for teacher==================================== --}}
{{-- ================================ student sign up==================================== --}}
{{-- @guest('student') --}}
<div class="modal fade looog-modal" id="student-signup" tabindex="-1" aria-labelledby="studentSignModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">


            {{-- ========================form ==== --}}
            <livewire:auth::site.student-register />
            {{-- ============end form ============ --}}



        </div>
    </div>
</div>
{{-- @endguest --}}
{{-- ======================================== end student sign up======================== --}}
{{-- ========================================student login======================== --}}
<!-- Modal -->
<div class="modal fade looog-modal" id="student-login" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">




            {{-- ========================form ==== --}}
            <livewire:auth::site.student-login />
            {{-- ============end form ============ --}}



        </div>
    </div>
</div>


{{-- =========================================end student login========================== --}}



{{-- ==============================forgetpassword teacher send email==================== --}}

<!-- Modal -->
<div class="modal fade looog-modal" id="forget-modal" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            {{-- ====================================== --}}
            <livewire:auth::site.forget-password-send-email />
            {{-- ================================== --}}
        </div>
    </div>
</div>

{{--========================= end forget password ==================================--}}

<!-- Modal -->
<div class="modal fade looog-modal" id="resetpassword-modal" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">



            <div class="modal-header d-block">
                <h5 class="modal-title" id="exampleModalLabel">اعادة تعيين كلمة السر</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="login-page-form-area">


                    <form action="#">
                        <div class="single-input-wrapper">
                            <label for="password">كلمة مرور جديدة</label>
                            <input id="password" class="pass-input" type="password" placeholder="" required />
                            <span class="toggle-password fal fa-eye"></span>
                        </div>
                        <div class="single-input-wrapper">
                            <label for="password">تأكيد كلمة المرور</label>
                            <input id="password" class="pass-input" type="password" placeholder="" required />
                            <span class="toggle-password fal fa-eye"></span>
                        </div>


                        <button type="submit" class="rts-btn d-block w-100"><i class="fal fa-globe"></i> تأكيد كلمة مرور
                            جديدة</button>

                    </form>
                </div>
            </div>



        </div>
    </div>
</div>

{{-- =================================end reset password =========================================== --}}
<!-- Modal -->
<div class="modal fade looog-modal" id="anotherway-modal" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header d-block">
                <h5 class="modal-title" id="exampleModalLabel">المزيد من الخيارات</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="login-page-form-area">
                    <h4 class="title">اختر طريقة أخرى للحصول على رمز التحقق </h4>

                    <form action="#">


                        <div class="check-way">

                            <div class="right-bos">


                                <label for="type-2">
                                    <div class="icoon"><img src="{{ asset('site/assets/images/sms.png') }}" alt="" />
                                    </div>
                                    <div class="sommetext">
                                        <p>رسالة نصية (SMS)</p>
                                        </span>سنرسل إليك الرمز.</span>
                                    </div>
                                </label>


                            </div>

                            <div class="left-bos">
                                <div class="check-box">

                                    <input type="radio" id="type-2" name="way" />
                                    <label for="type-2"></label>
                                </div>
                            </div>

                        </div>





                        <div class="check-way">

                            <div class="right-bos">


                                <label for="type-3">
                                    <div class="icoon"><img src="{{ asset('site/assets/images/whatsapp.png') }}"
                                            alt="" /></div>
                                    <div class="sommetext">
                                        <p>WhatsApp</p>
                                        </span>سنرسل رمزًا عبر الواي فاي.</span>
                                    </div>
                                </label>


                            </div>


                            <div class="left-bos">
                                <div class="check-box">

                                    <input type="radio" id="type-3" name="way" />
                                    <label for="type-3"></label>
                                </div>
                            </div>
                        </div>







                        <div class="check-way">

                            <div class="right-bos">


                                <label for="type-4">
                                    <div class="icoon"><img src="{{ asset('site/assets/images/mobile.png') }}" alt="" />
                                    </div>
                                    <div class="sommetext">
                                        <p>مكالمة هاتفية</p>
                                        </span>سنتصل بك لإعطائك رمز.</span>
                                    </div>
                                </label>


                            </div>


                            <div class="left-bos">
                                <div class="check-box">

                                    <input type="radio" id="type-4" name="way" />
                                    <label for="type-4"></label>
                                </div>
                            </div>

                        </div>





                        <div class="check-way">

                            <div class="right-bos">


                                <label for="type-5">
                                    <div class="icoon"><img src="{{ asset('site/assets/images/gmai.png') }}" alt="" />
                                    </div>
                                    <div class="sommetext">
                                        <p>Gmail</p>
                                        </span>سنتصل بك لإعطائك رمز.</span>
                                    </div>
                                </label>


                            </div>


                            <div class="left-bos">
                                <div class="check-box">

                                    <input type="radio" id="type-5" name="way" />
                                    <label for="type-5"></label>
                                </div>
                            </div>

                        </div>



                        <div class="btns-flx mt--40">
                            <button type="" class="rts-btn d-block w-100" data-bs-toggle="modal"
                                data-bs-target="#otp-modal" data-bs-dismiss="#anotherway-login" aria-label="Close">ارسال
                                رمز التحقق</button>

                            <button type="submit" class="rts-btn text-dark btn-border d-block w-100">المزيد</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


{{-- ============================================= --}}
<div class="modal fade otp-modal" id="parent-otp-verification-modal" tabindex="-1" aria-hidden="true"
    data-bs-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">





            {{-- ========================form ==== --}}
            {{-- <livewire:auth::site.student-register-otp /> --}}
            {{-- ============end form ============ --}}




        </div>
    </div>
</div>


{{-- ==========================parent login================================ --}}
<!-- Modal -->
<div class="modal fade looog-modal" id="parents-login" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">





            {{-- ========================form ==== --}}
            <livewire:auth::site.parent-login />
            {{-- ============end form ============ --}}




        </div>
    </div>
</div>

{{-- =============================endp[arenlogin =============================] --}}

{{-- ==========================parent sign up================================ --}}
<!-- Modal -->
<div class="modal fade looog-modal" id="parent-signup" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">





            {{-- ========================form ==== --}}
            <livewire:auth::site.parent-register />
            {{-- ============end form ============ --}}




        </div>
    </div>
</div>

{{-- =============================endp[arenlogin =============================] --}}
{{-- ========================================otp parentotp============================== --}}

<!-- Modal -->
<div class="modal fade otp-modal" id="parent-otp-modal" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            {{-- ========================form ==== --}}
            <livewire:auth::site.parent-register-otp />
            {{-- ============end form ============ --}}



        </div>
    </div>
</div>


{{-- =========================================end otp parent==================================== --}}


{{-- ========================================otpstudentotp============================== --}}

<!-- Modal -->
<div class="modal fade otp-modal" id="student-otp-modal" tabindex="-1" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            {{-- ========================form ==== --}}
            <livewire:auth::site.student-register-otp />
            {{-- ============end form ============ --}}



        </div>
    </div>
</div>


{{-- =========================================end otpstudent==================================== --}}
<div id="side-bar2" class="side-bar header-two">
    <button class="close-icon-menu"><i class="far fa-times"></i></button>
    <!-- inner menu area  -->

    <!-- mobile menu  -->
    <div class="mobile-menu-main">
        <nav class="nav-main mainmenu-nav mt--10">
            <a href="index.html" class="logo-area">
                <img src="{{ asset('site/assets/images/logo.png') }}" alt="logo" />
            </a>

            <ul class="mainmenu metismenu" id="mobile-menu-active">
                <li>
                    <a class="main" href="index.html">الرئيسية</a>
                </li>

                <li>
                    <a class="main" href="">من نحن</a>
                </li>

                <li class="has-droupdown">
                    <a class="main" class="nav-link" href="#">خدمات المركز</a>

                    <ul class="submenu mm-collapse">
                        <li>
                            <a href="courses.html" class="mobile-menu-link"> الدورات</a>
                        </li>
                        <li>
                            <a href="library.html" class="mobile-menu-link"> المكتبة</a>
                        </li>
                        <li>
                            <a href="" class="mobile-menu-link"> الابحاث</a>
                        </li>
                        <li>
                            <a href="" class="mobile-menu-link"> الاستشارات</a>
                        </li>
                        <li>
                            <a href="" class="mobile-menu-link">العيادات البحثية</a>
                        </li>
                        <li>
                            <a href="" class="mobile-menu-link"> معسكر البحث التربوي</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a class="main" href="">الاسئلة الشائعة</a>
                </li>

                <li class="has-droupdown">
                    <a class="main" href="#">المجتمع</a>

                    <ul class="submenu mm-collapse">
                        <li><a href="" class="mobile-menu-link">الاخبار</a></li>
                        <li><a href="" class="mobile-menu-link">المؤتمرات</a></li>
                        <li><a href="" class="mobile-menu-link">المسابقات</a></li>
                        <li><a href="" class="mobile-menu-link">الوظائف</a></li>
                    </ul>
                </li>

                <li>
                    <a class="main" href="">تواصل معنا</a>
                </li>
            </ul>

            <div class="rts-social-style-one mt--50">
                <ul>
                    <li>
                        <a href="#">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fa-brands fa-tiktok"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
    <!-- mobile menu -->
</div>


@push('scripts')
    <script>
        window.addEventListener('openModal_teacherOtp', () => {

            var teacherModal = bootstrap.Modal.getInstance(document.getElementById('teacher-sign'));
            if (teacherModal) {
                teacherModal.hide();
            }
            // افتح المودال الجديد
            var otpModal = new bootstrap.Modal(document.getElementById('teacher-otp-modal'));
            otpModal.show();
        });

        window.addEventListener('openModal_parentOtp', () => {

            var teacherModal = bootstrap.Modal.getInstance(document.getElementById('parent-signup'));
            if (teacherModal) {
                teacherModal.hide();
            }
            // افتح المودال الجديد
            var otpModal = new bootstrap.Modal(document.getElementById('parent-otp-modal'));
            otpModal.show();
        });
        window.addEventListener('openModal_studentOtp', () => {

            var teacherModal = bootstrap.Modal.getInstance(document.getElementById('student-signup'));
            if (teacherModal) {
                teacherModal.hide();
            }
            // افتح المودال الجديد
            var otpModal = new bootstrap.Modal(document.getElementById('student-otp-modal'));
            otpModal.show();
        });
    </script>



@endpush