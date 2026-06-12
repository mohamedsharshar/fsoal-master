<section class="loe-section">
    @section('title')
        @lang('ms_lang.verify_payment')
    @endsection
    <div class="container">
        <div class="row">

            @if ($type == 'class')
         
                <livewire:site::site.payments.teacher-group :id="$id" />
            @else
                <livewire:site::site.payments.plan :id="$id" />
            @endif

            <div class="col-md-7 col-12">
                <div class="rts-reviewd-area-dashed table-responsive">
                    <div class="loe-pay main-back">
                        <h4 class="title">@lang('ms_lang.payment_method')</h4>

                        <div class="information_module payment_options">
                            <ul>
                                <li>
                                    <label for="opt1">@lang('ms_lang.payment_card_discount')</label>

                                    <div class="br-images">
                                        <img src="{{ asset('uploads/pay01.png') }}" alt="Visa Cards" />
                                        <img src="{{ asset('uploads/pay02.png') }}" alt="Visa Cards" />
                                        <img src="{{ asset('uploads/pay03.png') }}" alt="Visa Cards" />
                                    </div>

                                    <div class="custom-radio">
                                        <input type="radio" id="opt1" class="" name="filter_opt"
                                            wire:model.change="payment_method" value="card" />
                                        <label for="opt1"> <span class="circle"></span></label>
                                    </div>
                                </li>
                                <li>
                                    <label for="opt1">@lang('ms_lang.paypal')</label>

                                    <div class="br-images">
                                        <img src="{{ asset('uploads/pay04.png') }}" alt="Visa Cards" />
                                    </div>

                                    <div class="custom-radio">
                                        <input type="radio" id="opt2" class="" name="filter_opt"
                                            wire:model.change="payment_method" value="paypal" />
                                        <label for="opt2"> <span class="circle"></span></label>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <div class="cpay-content mt--30">
                            <form wire:submit.prevent="apply_payment()">
                                <div class="row">
                                    <div class="col-md-12 col-12">
                                        <div class="form-group mb-0">
                                            <label for="fullname">@lang('ms_lang.card_owner_name')</label>
                                            <input id="fullname" type="text" placeholder="" name="fname" required
                                                wire:model="full_name" />
                                            @error('full_name')
                                                <span class="in-valid text-danger">* {{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-12 col-12">
                                        <div class="form-group mb-0">
                                            <label for="card-number">@lang('ms_lang.card_number')</label>
                                            <input id="card-number" type="text" placeholder="" name="card-number"
                                                required wire:model="card_number" />
                                            @error('card_number')
                                                <span class="in-valid text-danger">* {{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <div class="form-group mb-0">
                                            <label for="ver-code">@lang('ms_lang.card_verification_code')</label>
                                            <input id="ver-code" type="text" placeholder="" name="ver-code" required
                                                wire:model="ver_code" />
                                            @error('ver_code')
                                                <span class="in-valid text-danger">* {{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <div class="form-group mb-0">
                                            <label for="exp-date">@lang('ms_lang.expiry_date')</label>
                                            <input id="exp-date" type="text" placeholder="" name="exp-date" required
                                                wire:model="expire_date" />
                                            @error('expire_date')
                                                <span class="in-valid text-danger">* {{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>



                                <div class="single-checkbox-filter mt-4">
                                    <div class="check-box">
                                        <input type="checkbox" id="type-1" wire:model="save_card_data" />
                                        <label for="type-1">@lang('ms_lang.save_card_data')</label><br />

                                    </div>
                                </div>

                                <div class="single-checkbox-filter">
                                    <div class="check-box">
                                        <input type="checkbox" id="type-11" wire:model="return_policy" />
                                        <label for="type-11"><a href="">@lang('ms_lang.return_policy')</a></label>
                                    </div>
                                </div>



                                <div class="action flex-center">
                                    @if ($statusMessage)
                                        <div class="alert alert-success">
                                            {{ $statusMessage }}
                                        </div>
                                    @endif
                                    <button type="submit" class="rts-btn w100 w-100 d-block">
                                        @lang('ms_lang.verify_payment')<i class="sicon-sar"></i>
                                    </button>
                                </div>


                            </form>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@push('scripts')
    <script src="https://code.jquery.com/jquery-2.1.1.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.9.0/moment-with-locales.js"></script>
    <script
        src="https://cdn.rawgit.com/Eonasdan/bootstrap-datetimepicker/e8bddc60e73c1ec2475f827be36e1957af72e2ea/src/js/bootstrap-datetimepicker.js">
    </script>
    <script>
        var input = document.querySelector("#phone");
        window.intlTelInput(input, {
            // allowDropdown: false,
            // autoHideDialCode: false,
            // autoPlaceholder: "off",
            // dropdownContainer: document.body,
            // excludeCountries: ["us"],
            // formatOnDisplay: false,
            // geoIpLookup: function(callback) {
            //   $.get("http://ipinfo.io", function() {}, "jsonp").always(function(resp) {
            //     var countryCode = (resp && resp.country) ? resp.country : "";
            //     callback(countryCode);
            //   });
            // },
            // hiddenInput: "full_number",
            // initialCountry: "auto",
            // localizedCountries: { 'de': 'Deutschland' },
            // nationalMode: false,
            // onlyCountries: ['us', 'gb', 'ch', 'ca', 'do'],
            // placeholderNumberType: "MOBILE",
            // preferredCountries: ['cn', 'jp'],
            separateDialCode: true,
            utilsScript: "js/utils.js",
        });
    </script>
@endpush
