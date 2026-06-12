<div>



    <header class="header-one v-2 header--sticky">

        <div class="container col-12">
            <div class="row">
                <div class="col-lg-12">
                    <div class="header-one-wrapper">
                        <div class="left-side-header">
                            <a href="{{ route('home') }}" class="logo-area">
                                <img src="{{ asset('site/assets/images/logo.png') }}" alt="logo" />
                            </a>

                            <div class="main-nav-one">
                                <nav>
                                    <ul>
                                        <li> <a class="nav-link" href="{{ route('classes.index') }}">
                                                {{ __('ms_lang.group_classes') }}</a>

                                        </li>

                                        <li>
                                            <a class="nav-link" href="{{ route('find-teacher') }}">
                                                {{ __('ms_lang.search_for_teacher') }}</a>
                                        </li>

                                        <li>
                                            <a class="nav-link" href="{{ route('subscription-plans') }}">
                                                {{ __('ms_lang.subscription_plans') }}</a>
                                        </li>

                                        <li>
                                            <a class="nav-link"
                                                href="{{ route('about_us') }}">{{ __('ms_lang.about_us') }}</a>
                                        </li>

                                        <li>
                                            <a class="nav-link"
                                                href="{{ route('contact_us') }}">{{ __('ms_lang.contact') }}</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <div class="header-right-area-one">
                            <div class="actions-area">

                                {{-- ==============btn login======================== --}}
                                <div class="dropdown">



                                    <div class="buttons-area">
                                        <div class="btn-group">

                                            <button
                                                class="btn btn-outline-primary dropdown-toggle d-flex align-items-center"
                                                type="button" data-bs-toggle="dropdown" aria-expanded="false">

                                                <i class="fal fa-globe me-2 mx-1"></i>

                                                <span class="language-name">
                                                    @if (app()->getLocale() == 'en')
                                                        En
                                                    @else
                                                        Ar
                                                    @endif
                                                </span>
                                            </button>

                                            <!-- Dropdown Menu for Languages -->
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item" href="{{ url('/lang/en') }}">
                                                        <img src="{{ asset('flags/english-flag.png') }}"
                                                            alt="English Flag" class="flag-img me-2">
                                                        English
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ url('/lang/ar') }}">
                                                        <img src="{{ asset('flags/arabic-flag.png') }}"
                                                            alt="Arabic Flag" class="flag-img me-2">
                                                        العربية
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <style>
                                            /* Remove the arrow icon from the dropdown */
                                            .btn-group .dropdown-toggle::after {
                                                display: none;
                                            }

                                            /* Remove button border */
                                            .btn-group .btn {
                                                border: none;
                                                box-shadow: none;
                                            }

                                            /* Remove hover background color in dropdown items */
                                            .dropdown-menu .dropdown-item:hover {
                                                background-color: transparent;
                                                /* No hover effect */
                                            }

                                            /* Customize dropdown menu background */
                                            .dropdown-menu {
                                                border: none;
                                                box-shadow: none;
                                            }

                                            /* Optional: if you want the button itself to have a smooth look without border */
                                            .btn-group .btn {
                                                background-color: #f8f9fa;
                                                /* Light background */
                                                color: #333;
                                                /* Dark text */
                                                padding: 8px 15px;
                                                /* Adjust padding */
                                            }

                                            .language-name {
                                                font-weight: bold;
                                            }

                                            .flag-img {
                                                width: 18px;
                                                /* Set flag size */
                                                height: auto;
                                            }

                                            /* Dropdown items with flags */
                                            .dropdown-menu .dropdown-item {
                                                display: flex;
                                                align-items: center;
                                                padding: 10px 15px;
                                                font-size: 14px;
                                            }

                                            .dropdown-menu .dropdown-item img {
                                                width: 20px;
                                                /* Flag size */
                                                height: auto;
                                                margin-right: 10px;
                                                /* Space between flag and text */
                                            }
                                        </style>
                                        <a>
                                            <img src="{{ asset('site/assets/images/riyal.png') }}" alt="" />
                                        </a>



                                        @if (Auth::guard('web')->check())
                                            <style>
                                                .dropdown .btn-light {
                                                    background-color: #fff;
                                                    transition: all 0.25s ease-in-out;
                                                    border: none;
                                                }

                                                .dropdown .btn-light:hover,
                                                .dropdown .btn-light:focus {
                                                    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
                                                    background-color: #fff;
                                                }

                                                .object-fit-cover {
                                                    object-fit: cover;
                                                }

                                                .dropdown-menu {
                                                    border: none !important;
                                                    border-radius: 16px !important;
                                                    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
                                                    padding: 0;
                                                    margin-top: 10px !important;
                                                    min-width: 200px;
                                                    background: #fff;
                                                }

                                                .dropdown-item {
                                                    display: flex;
                                                    align-items: center;
                                                    padding: 10px 18px;
                                                    font-size: 14px;
                                                    color: #444;
                                                    transition: all 0.15s ease-in-out;
                                                }

                                                .dropdown-item i {
                                                    width: 18px;
                                                    text-align: center;
                                                    margin-inline-end: 8px;
                                                    color: #666;
                                                }

                                                .dropdown-item:hover {
                                                    background-color: #f5f5f5;
                                                    color: #000;
                                                }

                                                .dropdown-divider {
                                                    margin: 6px 0;
                                                }
                                            </style>

                                            <div class="custom-dropdown">
                                                <button
                                                    class="btn btn-light shadow d-flex align-items-center justify-content-between px-3 py-2 border-0"
                                                    type="button" id="studentDropdown" data-bs-toggle="dropdown"
                                                    aria-expanded="false" style="height: fit-content; border-radius: 1rem;">

                                                    <div class="d-flex align-items-center">
                                                        <div class="rounded-circle overflow-hidden ms-3"
                                                            style="width: 40px; height: 40px;">
                                                            <img src="{{ asset(Auth::user()->img ? 'uploads/' . Auth::user()->img : 'uploads/avatar.png') }}"
                                                                alt="user">

                                                        </div>
                                                    </div>

                                                    <i class="fas fa-chevron-down text-dark ms-1"></i>
                                                </button>

                                                <ul class="dropdown-menu dropdown-menu-end shadow-lg"
                                                    aria-labelledby="studentDropdown">
                                                    <li>
                                                        <a class="dropdown-item"
                                                            href="{{ url('/' . getUserPanel(auth()?->user()?->id)) }}">
                                                            <i class="fal fa-tachometer-alt"></i>
                                                            {{ __('ms_lang.dashboard') }}
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('logout') }}">
                                                            <i class="fal fa-sign-out-alt"></i>
                                                            {{ __('ms_lang.logout') }}
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        @else
                                            {{-- <a href="#" data-bs-target="#teacher-sign" data-bs-toggle="modal"
                                                class="rts-btn btn-border become_teacher">
                                                {{ __('ms_lang.become_teacher') }}</a> --}}
                                            <a href="{{ route('teacher_signup') }}"
                                                class="rts-btn btn-border become_teacher">
                                                {{ __('ms_lang.become_teacher') }}</a>

                                            <a href="#" data-bs-toggle="modal" data-bs-target="#becomeateacher"
                                                class="rts-btn">{{ __('ms_lang.login') }}</a>
                                        @endif
                                    </div>

                                    {{-- ==================end btn ====================== --}}

                                    <div class="menu-btn no-desk" id="menu-btn2">
                                        <svg width="30" height="16" viewBox="0 0 30 16" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <rect y="14" width="30" height="2" fill="#1F1F25"></rect>
                                            <rect y="7" width="23" height="2" fill="#1F1F25"></rect>
                                            <rect width="17" height="2" fill="#1F1F25"></rect>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </header>

    <style>
        .nav-link,
        .become_teacher {
            white-space: nowrap;
        }
    </style>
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
                        @if ($currentRoutex === 'referral_link')
                        @else
                            <div class="col">
                                <div class="log-card" data-bs-toggle="modal" data-bs-target="#teacher-login"
                                    data-bs-dismiss="#becomeateacher" aria-label="Close">
                                    <div class="log-img">
                                        <img src="{{ asset('site/assets/images/teacher.gif') }}" alt="" />
                                    </div>
                                    <h3>المعلم </h3>
                                </div>
                            </div>
                        @endif


                        @if ($currentRoutex === 'referral_link')
                            <div class="col">
                                <div class="log-card" data-bs-toggle="modal" data-bs-target="#student-signup"
                                    data-bs-dismiss="#becomeateacher" aria-label="Close">
                                    <div class="log-img">
                                        <img src="{{ asset('site/assets/images/student.gif') }}" alt="" />
                                    </div>
                                    <h3>الطلاب</h3>
                                </div>
                            </div>
                        @else
                            <div class="col">
                                <div class="log-card" data-bs-toggle="modal" data-bs-target="#student-login"
                                    data-bs-dismiss="#becomeateacher" aria-label="Close">
                                    <div class="log-img">
                                        <img src="{{ asset('site/assets/images/student.gif') }}" alt="" />
                                    </div>
                                    <h3>الطلاب</h3>
                                </div>
                            </div>
                        @endif

                        @if ($currentRoutex === 'referral_link')
                            <div class="col">
                                <div class="log-card mb-0" data-bs-toggle="modal" data-bs-target="#parent-signup"
                                    data-bs-dismiss="#becomeateacher" aria-label="Close">
                                    <div class="log-img">
                                        <img src="{{ asset('site/assets/images/family.gif') }}" alt="" />
                                    </div>
                                    <h3>اولياء الامور</h3>
                                </div>
                            </div>
                        @else
                            <div class="col">
                                <div class="log-card mb-0" data-bs-toggle="modal" data-bs-target="#parents-login"
                                    data-bs-dismiss="#becomeateacher" aria-label="Close">
                                    <div class="log-img">
                                        <img src="{{ asset('site/assets/images/family.gif') }}" alt="" />
                                    </div>
                                    <h3>اولياء الامور</h3>
                                </div>
                            </div>
                        @endif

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

    {{-- =========================================end otp for teacher==================================== --}}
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

    {{-- ========================= end forget password ================================== --}}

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


                            <button type="submit" class="rts-btn d-block w-100"><i class="fal fa-globe"></i> تأكيد
                                كلمة مرور جديدة</button>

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
                                        <div class="icoon"><img src="{{ asset('site/assets/images/sms.png') }}"
                                                alt="" /></div>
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
                                        <div class="icoon"><img src="{{ asset('site/assets/images/mobile.png') }}"
                                                alt="" /></div>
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
                                        <div class="icoon"><img src="{{ asset('site/assets/images/gmai.png') }}"
                                                alt="" /></div>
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
                                    data-bs-target="#otp-modal" data-bs-dismiss="#anotherway-login"
                                    aria-label="Close">ارسال رمز التحقق</button>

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


    {{-- =========================================end otpstudent==================================== --}}


    <div class="modal fade otp-modal" id="twofactor-otp-modal" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                {{-- ========================form ==== --}}
                <livewire:auth::site.two-factor-otp />
                {{-- ============end form ============ --}}

            </div>
        </div>
    </div>


    {{-- ======================================================== --}}

    <div id="side-bar2" class="side-bar header-two">
        <button class="close-icon-menu"><i class="far fa-times"></i></button>
        <!-- inner menu area  -->

        <!-- mobile menu  -->
        <div class="mobile-menu-main">
            <nav class="nav-main mainmenu-nav">
                <a href="{{ route('home') }}" class="logo-area">
                    <img src="{{ asset('site/assets/images/logo.png') }}" alt="logo" />
                </a>

                <ul class="mainmenu metismenu" id="mobile-menu-active">
                    <li>
                        <a class="main" href="{{ route('classes.index') }}">
                            {{ __('ms_lang.group_classes') }}</a>
                    </li>
                    <li>
                        <a class="main" href="{{ route('find-teacher') }}">
                            {{ __('ms_lang.search_for_teacher') }}</a>
                    </li>

                    <li>
                        <a class="main" href="{{ route('subscription-plans') }}">
                            {{ __('ms_lang.subscription_plans') }}</a>
                    </li>

                    <li>
                        <a class="main" href="{{ route('about_us') }}">{{ __('ms_lang.about_us') }}</a>
                    </li>

                    <li>
                        <a class="main" href="{{ route('contact_us') }}">{{ __('ms_lang.contact') }}</a>
                    </li>

                    @auth
                        <li class="has-droupdown">
                            <a class="main" href="#" style="display: flex; align-items: center; gap: 1rem;">
                                <div class="rounded-circle overflow-hidden ms-3" style="width: 40px; height: 40px;">
                                    <img src="{{ asset(Auth::user()->img ? 'uploads/' . Auth::user()->img : 'uploads/avatar.png') }}"
                                        alt="user">
                                </div>
                                <span>
                                    {{ Auth::user()->name . ' ' . Auth::user()->lname }}
                                </span>
                            </a>

                            <ul class="submenu mm-collapse">
                                <li><a href="" class="mobile-menu-link">@lang('ms_lang.dashboard')</a></li>
                                <li><a href="" class="mobile-menu-link">@lang('ms_lang.logout')</a></li>
                            </ul>
                        </li>
                    @endauth
                </ul>

                @guest
                    <div class="buttons-area">
                        <a href="#" class="rts-btn btn-border text-dark">@lang('ms_lang.become_teacher')</a>
                        <a href="#" data-bs-toggle="modal" data-bs-target="#becomeateacher"
                            class="rts-btn close-for-modal-menu">@lang('ms_lang.login')</a>
                    </div>
                @endguest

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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <div>
        <script>
            document.addEventListener('livewire:init', () => {
                Livewire.on('status_pending', (data) => {
                    Swal.fire({
                        confirmButtonText: 'حسناً',
                        width: 500,
                        showCloseButton: false,
                        customClass: {
                            popup: 'custom-swal-popup',
                            confirmButton: 'custom-swal-confirm-button'
                        },
                        didOpen: () => {
                            const popup = Swal.getPopup();
                            const colors = ['#ff6b6b', '#4ecdc4', '#45b7d1', '#f7b731', '#5f27cd',
                                '#00d2d3', '#ff9ff3', '#feca57'
                            ];
                            for (let i = 0; i < 80; i++) {
                                const confetti = document.createElement('div');
                                confetti.className = 'confetti';
                                confetti.style.left = Math.random() * 100 + '%';
                                confetti.style.backgroundColor = colors[Math.floor(Math.random() *
                                    colors.length)];
                                confetti.style.animationDelay = Math.random() * 0.5 + 's';
                                popup.appendChild(confetti);
                            }
                        },
                        html: `
                    <div style="text-align: center; padding: 20px;">
                        <div style="font-size: 70px; margin-bottom: 20px; animation: pop 0.5s ease;">
                            🎉
                        </div>
                        <h2 style="font-size: 26px; margin-bottom: 20px; color: #333; font-weight: 700;">
                            ${data[0].title}
                        </h2>
                        <p style="font-size: 15px; color: #666; line-height: 1.8; margin: 0;">
                            ${data[0].text}
                        </p>
                    </div>
                `
                    });
                });
            });
        </script>

        <style>
            .confetti {
                position: absolute;
                width: 8px;
                height: 8px;
                border-radius: 50%;
                animation: confetti-fall 3s ease-out forwards;
                pointer-events: none;
            }

            @keyframes confetti-fall {
                0% {
                    transform: translateY(-20px) rotate(0deg);
                    opacity: 1;
                }

                100% {
                    transform: translateY(500px) rotate(720deg);
                    opacity: 0;
                }
            }

            @keyframes pop {
                0% {
                    transform: scale(0);
                }

                50% {
                    transform: scale(1.1);
                }

                100% {
                    transform: scale(1);
                }
            }

            .custom-swal-popup {
                border-radius: 20px !important;
                padding: 40px 30px !important;
                overflow: visible !important;
            }

            .custom-swal-confirm-button {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
                border-radius: 8px !important;
                padding: 12px 40px !important;
                font-size: 15px !important;
                font-weight: 600 !important;
                border: none !important;
                color: white !important;
                cursor: pointer !important;
                transition: all 0.3s ease !important;
            }

            .custom-swal-confirm-button:hover {
                transform: translateY(-2px) !important;
                box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4) !important;
            }
        </style>
    </div>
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

        /////////////////////////////////////////////////////////////////////////

        window.addEventListener('openModal_twofactor', () => {
            // var teacherModal = bootstrap.Modal.getInstance(document.getElementById('twofactor'));
            // if (teacherModal) {
            //     teacherModal.hide();
            // }
            $('.modal').each(function () {
                if ($(this).is(':visible') && !$(event.target).closest('.modal-dialog').length) {
                    $(this).modal('hide');
                    $('.modal-backdrop').remove();
                }
            });
            var otpModaltwofactor = new bootstrap.Modal(document.getElementById('twofactor-otp-modal'));
            otpModaltwofactor.show();
            Livewire.dispatch('sendOtptwofactor');
        });
        //////////////////////////////////////////////////////////////////////////


        window.addEventListener('openModal_referrallink', () => {

            var otpModaltwofactor = new bootstrap.Modal(document.getElementById('becomeateacher'));
            otpModaltwofactor.show();

        });
    </script>
@endpush