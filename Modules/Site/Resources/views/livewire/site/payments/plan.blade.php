<div class="col-md-5 col-12">
    <div class="sive">
        <div class="tag-table main-back">

            <a href="#" style="color: #7A57D9;">@lang('ms_lang.payment_details')</a>
            <div class="wrap-card p-0 border-0">
                <div class="">
                    <div class="title">{{ $plan->name }}</div>

                </div>
            </div>

            <div class="pay-detail">
                <ul>
                    @if ($class->discout_amount)
                        <li>
                            <p>@lang('ms_lang.discount_amount')</p>
                            <p>{{ number_format($class->discount_amount, 2) }} <i class="sicon-sar"></i></p>
                        </li>
                    @endif
                    <li>
                        @php
                            $totalPrice = $class->discount_amount ? ($class->price_per_student - $class->discount_amount) : $class->price_per_student + 1.15 * $class->price_per_student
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

    <div class="sive p-0">

        <div class="price-to">

            <h3 class="m-0">{{ $plan->name }}</h3>
        </div>
        <div class="price-bot">

            {!! $plan->features !!}

        </div>
    </div>

</div>
