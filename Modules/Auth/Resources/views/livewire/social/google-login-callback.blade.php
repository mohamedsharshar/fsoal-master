
<div style="background-image: url('{{ asset('uploads/logo.png') }}');
 background-size: cover; background-position: center; height: 100vh;">

    <!-- header -->

    <!-- Modal -->
    {{-- @guest --}}
        <div class="modal fade looog-modal" id="becomeateacher" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header d-block">
                        <h5 class="modal-title" id="exampleModalLabel">قم بالتسجيل في تلاميذ ارينا</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-5 row-cols-md-2 row-cols-2 justify-content-center modal-rub">
                            <div class="col">
                                <div class="log-card" data-bs-toggle="modal" data-bs-target="#teacher-signup" data-bs-dismiss="#becomeateacher" aria-label="Close">
                                    <div class="log-img">
                                        <img src="{{ asset('site/assets/images/teacher.gif') }}" alt="" />
                                    </div>
                                    <h3>المعلم</h3>
                                </div>
                            </div>

                            <div class="col">
                                <div class="log-card" data-bs-toggle="modal" data-bs-target="#student-signup" data-bs-dismiss="#becomeateacher" aria-label="Close">
                                    <div class="log-img">
                                        <img src="{{ asset('site/assets/images/student.gif') }}" alt="" />
                                    </div>
                                    <h3>الطلاب</h3>
                                </div>
                            </div>

                            <div class="col">
                                <div class="log-card mb-0" data-bs-toggle="modal" data-bs-target="#parent-signup" data-bs-dismiss="#becomeateacher" aria-label="Close">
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






{{-- ==================================techer register================================================ --}}
    <!-- Modal -->
    <div class="modal fade looog-modal" id="teacher-signup" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                {{-- ========================form ==== --}}
              <livewire:auth::site.teacher-register
                  :email="$email"
                  :name="$name"
                  :inputstatus="$inputstatus"
                  :google_id="$google_id"
              />

                {{-- ============end form ============ --}}

            </div>
        </div>
    </div>
{{-- ========================================end teacher register====================================== --}}

    {{-- ================================ student sign up==================================== --}}

        <div class="modal fade looog-modal" id="student-signup" tabindex="-1" aria-labelledby="studentSignModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">


                    {{-- ========================form ==== --}}
                    <livewire:auth::site.student-register
                      :email="$email"
                      :name="$name"
                      :inputstatus="$inputstatus"
                      :google_id="$google_id"
                      />
                    {{-- ============end form ============ --}}



                </div>
            </div>
        </div>
    {{-- ======================================== end student sign up======================== --}}




{{-- ==========================parent sign up================================ --}}
    <!-- Modal -->
    <div class="modal fade looog-modal" id="parent-signup" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">





            {{-- ========================form ==== --}}
                <livewire:auth::site.parent-register
                 :email="$email"
                  :name="$name"
                  :inputstatus="$inputstatus"
                  :google_id="$google_id" />
                {{-- ============end form ============ --}}




            </div>
        </div>
    </div>

{{-- =============================endp[arenlogin =============================] --}}
    {{-- ========================================otp parentotp============================== --}}


{{-- =========================================end otp parent==================================== --}}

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


  </div>

@push('scripts')
<script>
    window.addEventListener('openModal_teacherOtp', () => {

        var teacherModal = bootstrap.Modal.getInstance(document.getElementById('teacher-sign'));
        if (teacherModal) {
            teacherModal.hide();
        }

        var otpModal = new bootstrap.Modal(document.getElementById('teacher-otp-modal'));
        otpModal.show();
    });
</script>
<script>
    window.addEventListener('openModal_parentOtp', () => {
        var teacherModal = bootstrap.Modal.getInstance(document.getElementById('parent-signup'));
        if (teacherModal) {
            teacherModal.hide();
        }

        var otpModal = new bootstrap.Modal(document.getElementById('parent-otp-modal'));
        otpModal.show();
    });




   function showBecomeTeacherIfNoModal() {

       var userComeFrom = "{{ $UserComeFrom ?? '' }}";


    if ($('.modal.show').length === 0) {
            var otpModal = new bootstrap.Modal(document.getElementById(userComeFrom));
            otpModal.show();
        }
    }


    document.addEventListener("DOMContentLoaded", function () {
        showBecomeTeacherIfNoModal();
    });


    $(document).on('hidden.bs.modal', function () {
        showBecomeTeacherIfNoModal();
    });
</script>


{{-- ============================================= --}}
<script>

    $(document).on('show.bs.modal', '.modal', function () {
        $('.modal').not(this).modal('hide');
        $('.modal-backdrop').remove();
    });


    $(document).on('click', function(event) {
        $('.modal').each(function() {
            if ($(this).is(':visible') && !$(event.target).closest('.modal-dialog').length) {
                $(this).modal('hide');
                $('.modal-backdrop').remove();
            }
        });
    });

    $(".modal-backdrop fade show").on('click', function() {
          $(this).modal('hide');
          $('.modal-backdrop').remove();
    });

</script>


@endpush
{{-- ========================================== --}}



