<div class="course-side-bar">

    <div class="thumbnail">
        <img src="{{ img_chk_exist($class->banner_path) }}" alt=" image">
        <div class="vedio-icone">
            @if (auth()->user()?->intro_video)
                <a class="video-play-button play-video popup-video" href="{{ $class->intro_video }}">
                    <span></span>
                </a>
            @endif
            <div class="video-overlay">
                <a class="video-overlay-close">×</a>
            </div>
        </div>
    </div>


    <div class="course-price">
        <p class="price">{{ $class->discount_amount ?: $class->price_per_student }}
            <img src="{{ asset('flags/SAR.png') }}" alt="SAR" style="width: 30px; height: 30px;">
            <i class="sicon-sar"></i>
        </p>
    </div>

    <button type="button" wire:click="checkBookSeat({{ $class->id }})" wire:loading.attr="disabled"
        wire:target="checkBookSeat" style="color:white; cursor:pointer;" class="rts-btn btn-primary"
        @if (!$book) disabled @endif>
        <span wire:loading.remove wire:target="checkBookSeat">
            @lang('ms_lang.book_a_seat')
        </span>
        <span wire:loading wire:target="checkBookSeat">
            <i class="fas fa-spinner fa-spin"></i>
            @lang('ms_lang.loading')
        </span>
    </button>



    <div class="what-includes">
        <h5 class="title">@lang('ms_lang.this_package_contains')</h5>
        <div class="single-include">
            <div class="left">
                <span>@lang('ms_lang.subject')</span>
            </div>
            <div class="right">
                <span>{{ $class->subject->name }}</span>
            </div>
        </div>

        <div class="single-include">
            <div class="left">
                <span>@lang('ms_lang.stagesx')</span>
            </div>
            <div class="right">
                <span>{{ $class->gradeLevel?->name }}</span>
            </div>
        </div>

        <div class="single-include">
            <div class="left">
                <span>@lang('ms_lang.curriculum')</span>
            </div>
            <div class="right">
                <span>{{ $class->curriculum?->name }}</span>
            </div>
        </div>


        <div class="single-include">
            <div class="left">
                <span>@lang('ms_lang.schedule')</span>
            </div>
            <div class="right">
                @if ($class->type == 'package')
                    @php
                        $days = (array) json_decode($class->schedule_days);
                        $daysLabels = array_map(fn($v) => __("ms_lang.$v"), $days);
                    @endphp
                    {{ implode(__('ms_lang.and'), $daysLabels) }}
                @else
                    {{ parseDate($class->class_start_time)?->translatedFormat('h:i A') }}
                @endif
            </div>
        </div>
        @if ($class->type == 'package')
            <div class="single-include">
                <div class="left">
                    <span>@lang('ms_lang.start_date')</span>
                </div>
                <div class="right">
                    <span>{{ parseDate($class->start_date)?->translatedFormat('d M, Y') }}</span>
                </div>
            </div>
            <div class="single-include">
                <div class="left">
                    <span>@lang('ms_lang.end_date')</span>
                </div>
                <div class="right">
                    <span>{{ parseDate($class->end_date)?->translatedFormat('d M, Y') }}</span>
                </div>
            </div>
        @else
            <div class="single-include">
                <div class="left">
                    <span>@lang('ms_lang.class_date')</span>
                </div>
                <div class="right">
                    <span>{{ parseDate($class->class_start_time)?->translatedFormat('d M, Y') }}</span>
                </div>
            </div>
        @endif
        <div class="single-include">
            <div class="left">
                <span>@lang('ms_lang.duration')</span>
            </div>
            <div class="right">
                <span>@lang('ms_lang.duration_with_minutes', ['time' => $class->duration_minutes])</span>
            </div>
        </div>

        <div class="single-include">
            <div class="left">
                <span>@lang('ms_lang.total_seats')</span>
            </div>
            <div class="right">
                <span>@lang('ms_lang.seats_count', ['count' => $class->max_students])</span>
            </div>
        </div>


        @if ($class->type == 'package')
            <div class="single-include">
                <div class="left">
                    <span>@lang('ms_lang.units')</span>
                </div>
                <div class="right">
                    <span>@lang('ms_lang.units_count', ['count' => $class->units->count()])</span>
                </div>
            </div>


            <div class="single-include">
                <div class="left">
                    <span>@lang('ms_lang.lessons')</span>
                </div>
                <div class="right">
                    <span>
                        @php
                            $count = $class->classes_per_week * $class->weeks;
                        @endphp

                        @lang('ms_lang.lessons_count', ['count' => $count])
                    </span>
                </div>
            </div>
        @else
            <div class="single-include">
                <div class="left">
                    <span>@lang('ms_lang.lessons')</span>
                </div>
                <div class="right">
                    <span>@lang('ms_lang.lessons_count', ['count' => 1])</span>
                </div>
            </div>
        @endif

        <div class="btns-flx">
            <a href="" data-bs-toggle="modal" data-bs-target="#shareModal">@lang('ms_lang.share')</a>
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






                // Livewire.on('select_child', () => {
                //  var modal = new bootstrap.Modal(document.getElementById('childrenModal'));
                //         modal.show();
                //         alert('hh');
                // });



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
                            window.selectChild = function(childId) {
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
        <script>
            function copyLink(url, button) {
                // alert(url);

                navigator.clipboard.writeText(url).then(() => {
                    // نغيّر شكل الأيقونة مؤقتاً
                    let originalHTML = button.innerHTML;

                    button.innerHTML = `
            <svg fill="green" viewBox="0 0 16 16">
                <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z"/>
            </svg>
        `;
                    setTimeout(() => {
                        button.innerHTML = originalHTML;
                    }, 2000);
                }).catch(err => {
                    console.error('Failed to copy link: ', err);
                    // alert('تعذر نسخ الرابط. يرجى المحاولة مرة أخرى.');
                });
            }
        </script>
        @push('styles')
            <style>
                .share-btn {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    border: none;
                    padding: 14px 32px;
                    border-radius: 12px;
                    font-weight: 600;
                    font-size: 1.05rem;
                    color: white;
                    cursor: pointer;
                    transition: all 0.3s ease;
                    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
                    display: inline-flex;
                    align-items: center;
                    gap: 8px;
                }

                .share-btn:hover {
                    transform: translateY(-3px);
                    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
                }

                .share-btn:active {
                    transform: translateY(-1px);
                }

                .modal-dialog {
                    max-width: 450px;
                }

                .modal-content {
                    border-radius: 24px;
                    border: none;
                    overflow: hidden;
                    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
                    background: white;
                }

                .modal-header {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    border: none;
                    padding: 28px 28px 24px;
                    position: relative;
                }

                .modal-title {
                    color: white;
                    font-size: 1.5rem;
                    font-weight: 700;
                    letter-spacing: -0.5px;
                }

                .btn-close {
                    filter: brightness(0) invert(1);
                    opacity: 0.8;
                    transition: opacity 0.2s;
                }

                .btn-close:hover {
                    opacity: 1;
                }

                .modal-body {
                    padding: 32px 28px;
                }

                .social-grid {
                    display: grid;
                    grid-template-columns: repeat(4, 1fr);
                    gap: 16px;
                }

                .social-btn {
                    width: 90px;
                    height: 90px;
                    border-radius: 20px;
                    border: none;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: white;
                    text-decoration: none;
                    transition: all 0.3s ease;
                    font-size: 0;
                    position: relative;
                    overflow: hidden;
                    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
                    cursor: pointer;
                }

                .social-btn::before {
                    content: '';
                    position: absolute;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: rgba(255, 255, 255, 0.1);
                    opacity: 0;
                    transition: opacity 0.3s;
                }

                .social-btn:hover {
                    transform: translateY(-8px);
                    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
                }

                .social-btn:hover::before {
                    opacity: 1;
                }

                .social-btn svg {
                    width: 42px;
                    height: 42px;
                    position: relative;
                    z-index: 1;
                }

                .whatsapp {
                    background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
                }

                .facebook {
                    background: linear-gradient(135deg, #1877F2 0%, #0A66C2 100%);
                }

                .twitter {
                    background: linear-gradient(135deg, #1DA1F2 0%, #1a8cd8 100%);
                }

                .linkedin {
                    background: linear-gradient(135deg, #0A66C2 0%, #004182 100%);
                }

                .telegram {
                    background: linear-gradient(135deg, #0088CC 0%, #0068a1 100%);
                }

                .email {
                    background: linear-gradient(135deg, #EA4335 0%, #c5221f 100%);
                }

                .reddit {
                    background: linear-gradient(135deg, #FF4500 0%, #cc3700 100%);
                }

                .copy {
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                }

                .divider {
                    height: 1px;
                    background: linear-gradient(to right, transparent, #e0e0e0, transparent);
                    margin: 20px 0;
                }

                .share-text {
                    text-align: center;
                    color: #666;
                    font-size: 0.95rem;
                    margin-top: 20px;
                    padding-top: 20px;
                    border-top: 1px solid #f0f0f0;
                }

                @media (max-width: 480px) {
                    .modal-dialog {
                        max-width: 100%;
                    }

                    .social-grid {
                        gap: 12px;
                    }

                    .social-btn {
                        width: 75px;
                        height: 75px;
                    }

                    .social-btn svg {
                        width: 36px;
                        height: 36px;
                    }
                }
            </style>
        @endpush







        {{-- ===================================== --}}

    </div>

</div>
