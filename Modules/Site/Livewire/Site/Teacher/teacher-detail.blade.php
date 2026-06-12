<div>



    @section('title')
    {{ __('ms_lang.teacher_details') }}
    @endsection

    <!-- course details area start -->
    <div class="rts-course-area rts-section-gap loe-course">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8 order-cl-1 order-lg-1 order-md-2 order-sm-2 order-2">


                    <div class="course-content-wrapper">

                        <div class="teacher-cardd no-mob">
                            <div class="single-instructor-area-details">
                                <a href="#" class="thumbnail">
                                    <img src="{{ img_chk_exist(@$teacher->img) }}" alt="instructor">
                                </a>
                                <div class="inner-instrustor-area">

                                    <div class="d-flex gap-3">

                                        <h5 class="title">
                                            {{ @$teacher->name ?? '' }}

                                        </h5>
                                        <div class="stars-area">
                                            <i class="fa-solid fa-star"></i>
                                            <span>
                                                {{ @$teacher->user_average_rating ?? '0' }}
                                                ({{ @$teacher->user_rating_count ?? '0' }})
                                            </span>
                                        </div>
                                    </div>


                                    <div class="stars-area-wrapper">

                                        <div class="users-area">
                                            <i class="fal fa-graduation-cap"></i>
                                            <span>
                                                {{ count(@$teacher->uniqueLearners) ?? '0' }}
                                                {{ app()->getLocale() == 'ar' ? 'طالب' : 'learner' }}

                                            </span>
                                        </div>
                                        <div class="users-area">
                                            <i class="fal fa-graduation-cap"></i>
                                            <span>
                                                {{ count($teacher->teacher_lessons) ?? '0' }}
                                                {{ app()->getLocale() == 'ar' ? 'الجلسات' : 'lessons' }}
                                            </span>
                                        </div>

                                    </div>



                                    <div class="btns-flx va-fave">


                                        <a href="" class="text-dark"><i class="fal fa-paper-plane"></i></a>
                                    </div>





                                    <div class="hour-instrustor-area">
                                        @php
                                        $data = $data = getUserCurriculumData(@$teacher?->id);

                                        @endphp


                                        <div class="te-hour-price">
                                            75 <i class="sicon-sar"></i>
                                        </div>


                                        @if (count($data['subjects']) > 0)
                                        <p>
                                            <strong>
                                                {{ app()->getLocale() == 'ar' ? 'يعلم:' : 'Teaches:' }}
                                            </strong>

                                            @php
                                            foreach ($data['subjects'] as $subject) {
                                            echo $subject->name . ', ';
                                            }
                                            @endphp
                                        </p>
                                        @endif

                                        @if (count($data['langs']) > 0)
                                        <p>
                                            <strong>
                                                {{ app()->getLocale() == 'ar' ? 'يتحدث:' : 'Talks:' }}
                                            </strong>
                                            @php
                                            foreach (@$data['langs'] as $lang) {
                                            echo @$lang->name . '-' . @$lang->lang . ', ';
                                            }

                                            @endphp
                                        </p>
                                        @endif




                                    </div>


                                </div>









                            </div>

                        </div>




                        <div class="module-wrapper border-0 mb-20">
                            <h6 class="title"> {{ app()->getLocale() == 'ar' ? 'عن:' : 'About:' }}
                                {{ @$teacher->name ?? '' }}
                            </h6>

                            {{-- ================== --}}

                            @if (isset($teacher->bio))
                            <p>

                                {!! @$teacher->bio ?? '' !!}
                            </p>
                            @endif

                            {{-- ========================== --}}


                        </div>










                        {{-- ===========================experiences=========================================== --}}


                        @foreach (@$experiences as $index => $experience)
                        <div class="teaccordionss-item">
                            <h2 class="teaccordionss-header" id="q{{ $index }}">
                                <button class="teaccordionss-button collapsed" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#a{{ $index }}">
                                    {{ @$experience->type ?? '' }}
                                </button>
                            </h2>
                            <div id="a{{ $index }}" class="teaccordionss-collapse collapse"
                                data-bs-parent="#faqAccordion">
                                <div class="teaccordionss-body">
                                    <div class="teacor-flx">
                                        <div>
                                            <p>{{ @$experience->start_date ?? '' }} -
                                                {{ @$experience->end_date ?? '' }}
                                            </p>
                                        </div>


@php
    $name = is_array($experience->name)
        ? $experience->name
        : json_decode($experience->name ?? '{}', true);

    $description = is_array($experience->description)
        ? $experience->description
        : json_decode($experience->description ?? '{}', true);
@endphp




                                        <div>
                                       {{-- <p>{{ @$experience?->name['ar'] ?? '' }}</p>

                                        <p>{{ @$experience?->description['ar'] ?? '' }}</p> --}}
                                        <p>{{ $name[app()->getLocale()] ?? '' }}</p>
                                        <p>{{ $description[app()->getLocale()] ?? '' }}</p>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach


                        {{-- ================================================================= --}}

                        <div class="mt--50">
                            <h6 class="title">
                                <h3>{{ __('ms_lang.available_times') }}</h3>

                            </h6>
                            <div class="module-wrapper">
                                <div class="row" style="direction: ltr">

                                    {{-- <div class="form-group">
                                                <div class="datetimepicker" id="picker1"></div>
                                            </div> --}}

                                    <livewire:site::site.find-teacher.calendar :teacherId="$teacher_id" :btn="true" />






                                </div>
                            </div>





                        </div>



                    </div>





                    <!--  section area -->
                    <livewire:site::site.teacher.others-opinion />
                    <!--  section area -->



                    <div class="">




                        {{-- --}}


                        <!--  section area -->
                        <livewire:site::site.teacher.classes />
                        <!--  section area -->








                    </div>











                </div>








                <div class="col-lg-4 order-cl-2 order-lg-2 order-md-1 order-sm-1 order-1">
                    <!-- right- sticky bar area -->


                    <div class="teacher-cardd no-desk">
                        <div class="single-instructor-area-details">
                            <a href="#" class="thumbnail">
                                <img src="assets/images/boy.jpg" alt="instructor">
                            </a>
                            <div class="inner-instrustor-area">

                                <div class="d-flex gap-3">

                                    <h5 class="title">ا.محمد العتيبي</h5>
                                    <div class="stars-area">
                                        <i class="fa-solid fa-star"></i>
                                        <span>4.5 (15)</span>
                                    </div>
                                </div>


                                <div class="stars-area-wrapper">

                                    <div class="users-area">
                                        <i class="fal fa-graduation-cap"></i>
                                        <span>674 طالب</span>
                                    </div>
                                    <div class="users-area">
                                        <i class="fal fa-graduation-cap"></i>
                                        <span>45 الجلسات</span>
                                    </div>
                                    <div class="users-area">
                                        <i class="fal fa-graduation-cap"></i>
                                        <span>2الدورات</span>
                                    </div>
                                </div>



                                <div class="btns-flx va-fave">
                                    <a href="" class="text-dark"><i class="fal fa-heart"></i></a>

                                    <a href="" class="text-dark"><i class="fal fa-paper-plane"></i></a>
                                </div>





                                <div class="hour-instrustor-area">
                                    <div class="te-hour-price">
                                        75 <i class="sicon-sar"></i>
                                    </div>
                                    <p><strong>يعلم :</strong> الجبر, الحساب والرياضيات الأساسية, بيولوجيا, حساب
                                        التفاضل, فلسفة, فيزياء, كيمياء, هندسة
                                    </p>
                                    <p><strong>يتحدث :</strong> الانجليزية , العربية</p>
                                </div>


                            </div>









                        </div>

                    </div>




                    <div class="right-course-details m-0">
                        <!-- single course-sidebar -->
                        <div class="course-side-bar">
                            <div class="thumbnail">
                                <img src="{{ img_chk_exist(@$teacher->img) }}">
                                <div class="vedio-icone">
                                    <a class="video-play-button play-video popup-video" {{-- href="https://www.youtube.com/watch?v=ezbJwaLmOeM"> --}}
                                        href="{{ @$teacher->intro_video }}">
                                        <span></span>
                                    </a>
                                    <div class="video-overlay">
                                        <a class="video-overlay-close">×</a>
                                    </div>
                                </div>
                            </div>



                            <div class="dep-flx">
                                <a href="#" class="rts-btn btn-border">{{ __('ms_lang.send_message') }}</a>

                                @if (Auth::check() && in_array(Auth::user()->role_id, [\App\Models\User::STUDENT, \App\Models\User::PARENT]))
                                <a wire:click="addToFavorite()" class="rts-btn btn-border fav-btn"><i
                                        class="fal fa-heart"></i></a>
                                @endif

                            </div>


                            <a href="{{ route('payments.index', ['type' => 'teacher', 'id' => @$teacher->id]) }}" class="rts-btn btn-primary"> {{ __('ms_lang.book_now') }}</a>

                            <div class="what-includes">

                                <p class="text-center text-dark pb-4 border-bottom">{{ __('ms_lang.trial_lesson_once') }}</p>





                                <div class="wrap-card border-0">
                                    <label class="segmented" aria-label="اختيار مدة الحصة">
                                        <input type="checkbox" aria-label="بدّل المدة" />

                                        <div class="opt" data-second>
                                            <span>30 {{ __('ms_lang.minutes') }}</span>
                                            <small>— <span class="price-badge">
                                                    {{ @$subject_price->duration_30_enabled ?? ($prices[0]->duration_30_enabled ?? '0.00') }}
                                                    <i class="sicon-sar"></i></span></small>
                                        </div>
                                        <div class="opt" data-first>
                                            <span>60 {{ __('ms_lang.minutes') }}</span>
                                            <small>— <span class="price-badge">
                                                    {{ @$subject_price->duration_60_enabled ?? ($prices[0]->duration_60_enabled ?? '0.00') }}
                                                    <i class="sicon-sar"></i></span></small>
                                        </div>

                                        <span class="thumb" aria-hidden="true"></span>
                                    </label>

                                </div>


                                <ul class="cer-subject">
                                    @if (count(@$prices) > 0)
                                    @foreach (@$prices as $price)
                                    <li style="cursor: pointer;"
                                        class="@if (@$price->id == @$subject_price?->id) liselected @endif "
                                        wire:click="getSubjectPrice({{ @$price->subject_id }})">
                                        <span>{{ @$price->subject->name ?? 'not added' }}</span>
                                        <span><i class="sicon-sar"></i>
                                            {{ @$price->duration_60_enabled ?? '0.00' }}</span>
                                    </li>
                                    @endforeach
                                    @else
                                    <li><span> {{ __('ms_lang.not_added_yet') }} </span><span><i
                                                class="sicon-sar"></i> 0.00</span></li>
                                    @endif
                                </ul>

                                <style>
                                    .liselected {
                                        background-color: #f5f5f5;
                                    }
                                </style>
                                </style>




                            </div>
                        </div>
                        <!-- single course-sidebar end -->
                    </div>
                    <!-- right- sticky bar area end -->
                </div>


            </div>
        </div>
    </div>
    <!-- course details area end -->








    <!-- Modal -->
    <div class="modal fade book-modal" wire:ignore.self id="newOrderModal" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-body p-5">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i
                            class="fal fa-times"></i></button>
                    <div class="hhead">
                        <h5 class="modal-title" id="exampleModalLabel">
                            {{-- @if ($class_id > 0)
                            {{ __('ms_lang.book_class') }}
                            @else --}}
                            {{ __('ms_lang.book_private_lesson') }}
                            {{-- @endif --}}
                        </h5>
                    </div>

                    <div class="book-detailss">
                        <div class="bboox">
                            <p>{{ $teacher->name ?? '' }} -
                                {{-- {{ $data['subjects'][0]?->name }} --}}
                            </p>

                        </div>

                        <div class="container p-0">
                            <div class="row g-0">
                                <div class="col-md-6">
                                    <div class="book-detailss">
                                        <div class="bboox">
                                            <p> {{ __('ms_lang.price') }} </p>
                                            {{ $bookprice ?? '' }}
                                            <span> <i class="sicon-sar"></i></span>
                                        </div>

                                        <div class="bboox">
                                            <p>{{ __('ms_lang.duration') }}</p>
                                            <span>m60 </span>
                                        </div>


                                        <div class="bboox">
                                            <p>{{ __('ms_lang.subject') }}</p>
                                            <span>{{ @$booksubject->name ?? '' }}</span>
                                        </div>

                                    </div>

                                </div>

                                <div class="col-md-6">
                                    <div class="book-consel">

                                        <div>
                                            <label for="subject">{{ __('ms_lang.choose_subject') }}:</label>
                                            <select wire:model.live="booksubject_id" id="subject"
                                                class="form-select">
                                                <option value="">-- {{ __('ms_lang.choose_subject') }} --</option>
                                                @foreach (@$prices as $p)
                                                <option value="{{ @$p->subject_id }}">
                                                    {{ @$p->subject->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>








<br class="mt-5">

@if($booksubject_id)
<a wire:click="startBookSeat()"
   wire:loading.attr="disabled"
   wire:target="startBookSeat"
   style="color:white; cursor:pointer;"
   class="rts-btn btn-primary">
    <span wire:loading.remove wire:target="startBookSeat">
        @lang('ms_lang.book_a_seat')
    </span>
    <span wire:loading wire:target="startBookSeat">
        <i class="fas fa-spinner fa-spin"></i>
        @lang('ms_lang.loading')
    </span>
</a>
@endif





                                    </div>




                                </div>
                            </div>
                        </div>













                    </div>
                </div>
            </div>
        </div>







<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('livewire:init', () => {
    Livewire.on('paycheck', (data) => {
        const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
        });


        Toast.fire({
                    icon: data[0].icon ?? 'success',
                    title: data[0].title ?? '',
                    text: data[0].text ?? ''
                });

    });
});


</script>




<script>
document.addEventListener('livewire:init', () => {
    Livewire.on('booked_from_wallet', (data) => {
        Swal.fire({
            showConfirmButton: true,
            confirmButtonText: 'Got it!',
            width: 400,
            background: '#fff',
            customClass: {
                popup: 'custom-swal-popup',
                confirmButton: 'custom-swal-confirm-button'
            },
            html: `
                <div style="text-align: center; padding: 10px;">
                    <div class="success-icon" style="
                        font-size: 64px;
                        margin-bottom: 16px;
                        animation: pop 0.4s ease;
                    ">
                        🎉
                    </div>
                    <h2 style="
                        font-size: 24px;
                        margin-bottom: 8px;
                        color: #333;
                    ">
                        ${data[0].title ?? 'Success!'}
                    </h2>
                    <p style="
                        font-size: 16px;
                        color: #555;
                        margin: 0;
                    ">
                        ${data[0].text ?? 'Your booking from wallet is confirmed.'}
                    </p>
                </div>
            `
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.reload();
            }
        });


    });
});
</script>








{{-- ============================== --}}






<script>
document.addEventListener('livewire:init', () => {
    Livewire.on('select_child', (data) => {
        const children = data[0]?.children;
        let siteurl = @json(asset('/uploads'));

        if (!children || children.length === 0) {
            Swal.fire('No children found', '', 'error');
            return;
        }

        let childrenHtml = '';
        children.forEach(child => {
            childrenHtml += `
                <div
                    id="child-${child.id}"
                    style="display:flex; align-items:center; margin-bottom:12px; cursor:pointer; padding:5px; border-radius:6px; transition:0.2s; border:1px solid #eee;"
                    onclick="selectChild(${child.id})"
                    onmouseover="this.style.backgroundColor='#f0f0f0'"
                    onmouseout="this.style.backgroundColor=this.dataset.selected === 'true' ? '#d1e7fd' : 'transparent'"
                    data-selected="false"
                >
                    <img src="${siteurl}/${child.img || '/avatar.png'}" style="width:50px; height:50px; border-radius:50%; margin-right:12px;">
                    <span style="font-size:16px; color:#333;">${child.name}</span>
                </div>
            `;
        });

        let selectedChildId = null;

        Swal.fire({
            confirmButtonText: 'Confirm',
            width: 500,
            showCloseButton: true,
            allowOutsideClick: false,
            customClass: {
                popup: 'custom-swal-popup',
                confirmButton: 'custom-swal-confirm-button'
            },
            html: `
                <div style="text-align: center; padding: 20px;">
                    <div style="font-size: 70px; margin-bottom: 20px; animation: pop 0.5s ease;">
                        👨‍👧‍👦
                    </div>
                    <h2 style="font-size: 26px; margin-bottom: 20px; color: #333; font-weight: 700;">
                        Select a Child
                    </h2>
                    <div style="max-height:300px; overflow-y:auto; text-align:left;">
                        ${childrenHtml}
                    </div>
                </div>
            `,
            didOpen: () => {
                window.selectChild = function(childId){
                    // Reset all children background
                    children.forEach(c => {
                        let el = document.getElementById(`child-${c.id}`);
                        el.dataset.selected = 'false';
                        el.style.backgroundColor = 'transparent';
                    });

                    // Highlight selected child
                    let selectedEl = document.getElementById(`child-${childId}`);
                    selectedEl.dataset.selected = 'true';
                    selectedEl.style.backgroundColor = '#d1e7fd'; // light blue

                    selectedChildId = childId; // store selected child
                }
            },
            preConfirm: () => {
                if (!selectedChildId) {
                    Swal.showValidationMessage('Please select a child first');
                    return false;
                }
                // Call Livewire method to book the seat
                @this.call('bookSeatForChild', selectedChildId);
            }
        });
    });
});
</script>








{{-- ===================================== --}}


    </div>



    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('livewire:initialized', () => {
            @this.on('unauth', (event) => {
                Swal.fire({
                    icon: 'warning',
                    title: 'Unauthorized',
                    text: event.message,
                    showConfirmButton: true,
                    confirmButtonText: 'Close'
                });
            });



            @this.on('open_new_order_modal', () => {
                let modal = new bootstrap.Modal(document.getElementById('newOrderModal'));
                modal.show();
            });


        });
    </script>


{{-- =================================================================== --}}



{{-- ================================================================== --}}

    @endpush

    @push('styles')
        <style>
            body * {
                scroll-behavior: smooth;
            }
        </style>
    @endpush
