<div class="course-side-bar">
    <div class="thumbnail">
        <img src="{{ img_chk_exist($class->banner_path) }}" alt=" image">
        <div class="vedio-icone">
            <a class="video-play-button play-video popup-video" href="{{ $class->intro_video }}">
                <span></span>
            </a>
            <div class="video-overlay">
                <a class="video-overlay-close">×</a>
            </div>
        </div>
    </div>


    <div class="course-price">
        <p class="price">{{ $class->discount_amount ?: $class->price_per_student }} <i class="sicon-sar"></i></p>
    </div>


    {{-- <div class="dep-flx">
        <a href="#" class="rts-btn btn-border">@lang('ms_lang.send_message')</a>


        @if (Auth::check() && in_array(Auth::user()->role_id, [\App\Models\User::STUDENT, \App\Models\User::PARENT]))
            <a wire:click="addToFavorite()" class="rts-btn btn-border fav-btn"><i class="fal fa-heart"></i></a>
        @endif

    </div> --}}


    {{-- <a href="{{ route('payments.index', ['type' => 'class', 'id' => $class->id]) }}" class="rts-btn btn-primary">@lang('ms_lang.book_a_seat')</a> --}}
    {{-- <a wire:click="checkBookSeat({{ $class->id }})"
            style="color:white; cursor:pointer;" class="rts-btn btn-primary">
            @lang('ms_lang.book_a_seat')
        </a> --}}

<a wire:click="checkBookSeat({{ $class->id }})"
   wire:loading.attr="disabled"
   wire:target="checkBookSeat"
   style="color:white; cursor:pointer;"
   class="rts-btn btn-primary">
    <span wire:loading.remove wire:target="checkBookSeat">
        @lang('ms_lang.book_a_seat')
    </span>
    <span wire:loading wire:target="checkBookSeat">
        <i class="fas fa-spinner fa-spin"></i>
        @lang('ms_lang.loading')
    </span>
</a>



    <div class="what-includes">
        <h5 class="title">@lang('ms_lang.this_package_contains')</h5>
        <div class="single-include">
            <div class="left">
                <span>@lang('ms_lang.subject')</span>
            </div>
            <div class="right">
                <span>{{ $class->subject?->name }}</span>
            </div>
        </div>
        <div class="single-include">
            <div class="left">
                <span>@lang('ms_lang.schedule')</span>
            </div>
            <div class="right">
                <span>{{ parseDate($class->class_start_time)?->translatedFormat('D') }}</span>
            </div>
        </div>
        @if ($class->type == 'package')
            <div class="single-include">
                <div class="left">
                    <span>@lang('ms_lang.start_date')</span>
                </div>
                <div class="right">
                    <span>{{ parseDate($class->start_date)?->format('d ' . __(parseDate($class->start_date)->format('M')) . ', Y') }}</span>
                </div>
            </div>
            <div class="single-include">
                <div class="left">
                    <span>@lang('ms_lang.end_date')</span>
                </div>
                <div class="right">
                    <span>{{ parseDate($class->end_date)?->format('d ' . __(parseDate($class->end_date)->format('M')) . ', Y') }}</span>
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
                <span>@lang('ms_lang.seats')</span>
            </div>
            <div class="right">
                <span>@lang('ms_lang.seats_count', ['count' => $class->capacity])</span>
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
                    <span>@lang('ms_lang.lessons_count', ['count' => $class->classes->count()])</span>
                </div>
            </div>
        @endif




        <div class="btns-flx">
            {{-- <a href="" class="">@lang('ms_lang.share')</a>

            <a href="" class="">@lang('ms_lang.gift')</a> --}}

            <a href="{{ route('payments.index', ['type' => 'class', 'id' => $class->id]) }}" class="">@lang('ms_lang.apply_copoun')</a>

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

</div>
