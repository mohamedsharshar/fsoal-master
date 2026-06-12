<div class="col-md-5 col-12">
    <div class="sive">
        <div class="tag-table main-back">





            <div class="single-instructor-area-details">
                <a href="#" class="thumbnail">
                    <img src="{{ img_chk_exist($class->teacher->img) }}" alt="{{ $class->teacher->name  }} image">
                </a>
                <div class="inner-instrustor-area">
                    <div class="d-flex g-3">
                        <h5 class="title">{{ $class->teacher->name }}</h5>

                        <div class="stars-area">
                            <i class="fa-solid fa-star"></i>
                            <span>{{ $class->teacher->rating }} ({{ $class->teacher->userRates->count() }})</span>
                        </div>
                    </div>

                    <div class="stars-area-wrapper">

                        <div class="users-area">
                            <i class="fal fa-graduation-cap"></i>
                            <span>674 طالب</span>
                        </div>
                        <div class="users-area">
                            <i class="fal fa-graduation-cap"></i>
                            <span>{{ $class->teacher->lessons->count() }} @lang('ms_lang.classes')</span>
                        </div>
                        <div class="users-area">
                            <i class="fal fa-graduation-cap"></i>
                            <span>{{ $class->teacher->lessons->where('type', 'package')->count() }} @lang('ms_lang.packages')</span>
                        </div>
                    </div>
                </div>
            </div>








            <div class="wrap-card">
                <div class="">
                    <div class="title">@lang('ms_lang.' . $class->type)</div>


                    {{-- <label class="segmented" aria-label="اختيار مدة الحصة">
                        <input type="checkbox" aria-label="بدّل المدة" />

                        <div class="opt" data-second>
                            <span>30 دقيقة</span>
                            <small>— <span class="price-badge">50 <i class="sicon-sar"></i></span></small>
                        </div>
                        <div class="opt" data-first>
                            <span>60 دقيقة</span>
                            <small>— <span class="price-badge">50 <i class="sicon-sar"></i></span></small>
                        </div>

                        <span class="thumb" aria-hidden="true"></span>
                    </label> --}}

                    <div class="info">

                        <div class="date">
                            <div class="month">{{ parseDate($class->start_date ?: $class->class_start_time)?->translatedFormat('M') }}</div>
                            <div class="day">{{ parseDate($class->start_date ?: $class->class_start_time)?->translatedFormat('d') }}</div>
                        </div>

                        <div class="when">
                            <div class="time">{{ parseDate($class->start_date ?: $class->class_start_time)?->translatedFormat('H:i A') }}</div>
                            <div class="tz">@lang('ms_lang.timezone'): {{ Auth::user()->time_zone ?: 'N/A' }}</div>
                        </div>

                    </div>
                </div>
            </div>







            <div class="pay-detail">
                <ul>
                    <li>
                        <p>@lang('ms_lang.main_price')</p>
                        <p>{{ $class->price_per_student }} <i class="sicon-sar"></i></p>
                    </li>
                    <li>
                        <p>@lang('ms_lang.vat_price')</p>
                        <p>{{ number_format(0.15 * $class->price_per_student, 2) }} <i class="sicon-sar"></i></p>
                    </li>
                    @if ($class->discout_amount)
                        <li>
                            <p>@lang('ms_lang.discount_amount')</p>
                            <p>{{ number_format($class->discount_amount, 2) }} <i class="sicon-sar"></i></p>
                        </li>
                    @endif
                    <li>
                        @php
                            $totalPrice = $class->discount_amount ? ($class->price_per_student - $class->discount_amount) * 1.15 : 1.15 * $class->price_per_student
                        @endphp
                        <strong>@lang('ms_lang.total_price')</strong> <strong>{{ $totalPrice }} <i class="sicon-sar"></i></strong>
                    </li>
                </ul>
            </div>



            <div class="pay-discount-card">
                <div class="ir-discount">
                    <label>@lang('ms_lang.discount_code')</label>
                    <form action="$parent.apply_coupon">
                        <input class="form-control mb-0" type="text" name="coupon" wire:model="$parent.coupon_code"/>
                        <button class="rts-btn" type="submit">@lang('ms_lang.apply_copoun')</button>
                    </form>
                </div>
            </div>


        </div>
    </div>
</div>
