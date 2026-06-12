<div>




    <div class="modal-body">
        <div class="login-page-form-area">

            <div class="otp-title">
                <img src="{{ asset('site/assets/images/mail.gif') }}" alt="top">
                <h2> Two Factor Auth </h2>
                <h4>{{ $user?->email ?? 'Email not found' }}</h4>
                <p>سيتم إرسال رابط التسجيل إلى بريدك الإلكتروني في 60 ثانية ، يرجى التحقق من ذلك. أيضًا ، إذا لم تجد
                    البريد الإلكتروني ، تحقق من قسم البريد العشوائي.</p>



                <form action="#">

                    {{-- {{$otp}} --}}


                    <div class="d-flex otp-input docode" style="direction: ltr">
                        <input type="text" maxlength="1" inputmode="numeric"
                            class="form-control otp-input-field text-center" />
                        <input type="text" maxlength="1" inputmode="numeric"
                            class="form-control otp-input-field text-center" />
                        <input type="text" maxlength="1" inputmode="numeric"
                            class="form-control otp-input-field text-center" />
                        <input type="text" maxlength="1" inputmode="numeric"
                            class="form-control otp-input-field text-center" />
                        <input type="text" maxlength="1" inputmode="numeric"
                            class="form-control otp-input-field text-center" />
                        <input type="text" maxlength="1" inputmode="numeric"
                            class="form-control otp-input-field text-center" />
                    </div>

                    {{--
<div class="resend-text">
         لم تتلق الرمز ؟
          <span class="resend-link" onclick="resendOTP()">الارسال مرة اخري</span>
          <span id="timer"></span>
      </div>  --}}


                    {{-- ======= counterremaining time ========= --}}


                    <div class="mt-4 mb-4 d-flex flex-column align-items-center">

                        @error('otp')
                            <div class="text-danger mb-2 col-12 text-center">{{ $message }}</div>
                        @enderror

                        @if ($count && $count > 0)
                            @if ($time_remaining > 0)
                                <div id="timer_twofactor" class="fs-4 text-success mb-3">{{ $time_remaining }}</div>
                                <small class="text-muted">انتظر لإعادة الإرسال</small>
                            @else
                                <button id="resendOtpBtn"
                                type="button"
                                 wire:click="ResendOtp" 
                                 wire:loading.attr="disabled"
                                    class="btn btn-outline-success d-flex align-items-center
                                        justify-content-center px-4 py-2">

                                    <span wire:loading.remove>إعادة الإرسال</span>
                                    <div wire:loading wire:target="ResendOtp"
                                        class="spinner-border spinner-border-sm text-success ms-2" role="status">
                                        <span class="visually-hidden">جاري الإرسال...</span>
                                    </div>
                                </button>
                            @endif
                        @else
                            <p class="text-danger mt-3">
                                لقد تجاوزت الحد الأقصى للمحاولات خلال الساعة . يرجى المحاولة فى وقت لاحق.
                            </p>
                        @endif
                    </div>
                    {{-- =======end counter======= --}}


                    {{-- btn supmit --}}

                    <button type="submit" class="rts-btn d-block w-100" wire:click.prevent="verifyOtp">
                        <span wire:loading.remove wire:target="verifyOtp">
                            <i class="fal fa-globe"></i> تأكيد
                        </span>
                        <span wire:loading wire:target="verifyOtp">
                            <div class="spinner-border spinner-border-sm text-light" role="status"></div>
                            جارى التحقق...
                        </span>
                    </button>




                    {{-- <button type="submit" class="rts-btn d-block w-100" data-bs-toggle="modal" data-bs-target="#resetpassword-modal" data-bs-dismiss="#otp-modal" aria-label="Close"><i class="fal fa-globe"></i> تأكيد</button> --}}




                </form>




                {{-- ===== tries count==== --}}

                @if ($count >= 0)
                    <div class="mt-3 col-12 text-center">
                        <span>المحاولات المتبقية: </span>
                        <span
                            class="{{ $count > 0 ? 'text-success fw-bold' : 'text-danger fw-bold' }}">{{ $count }}</span>
                    </div>
                @endif
                {{-- ======end tries count==== --}}

            </div>
        </div>
    </div>

</div>


@push('scripts')
    <script>
        // document.addEventListener("livewire:navigated", () => {
        //   alert('hello');
        //     startTimer();
        // });
        function startTimer_twofactor() {
            var remain = @json($time_remaining);
            var count = @json($count);
            var timerEl = $("#timer_twofactor");
            let interval;

            if (window.otpTimerInterval) {
                clearInterval(window.otpTimerInterval);
            }

          
            if (count > 0 && remain > 0 && timerEl) {
                interval = setInterval(() => {
                    remain--;
                    $('#timer_twofactor').text(remain);
                    if (remain === 0) {
                        clearInterval(interval);
                        @this.call('resetTimer_twofactor');
                        callResetTimer();
                    }
                }, 1000);
                window.otpTimerInterval = interval;
            } else {
                if (interval) clearInterval(interval);
                callResetTimer();
            }
        }

        function callResetTimer() {
            @this.call('resetTimer_twofactor');
        }

        document.addEventListener("start_timer_twofactor", function() {
            startTimer_twofactor();
        });
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const inputs = document.querySelectorAll(".otp-input-field");
            inputs[0].focus();
            inputs.forEach((input, index) => {
                input.addEventListener("input", (e) => {
                    let val = e.target.value.replace(/\D/g, "");
                    if (!val) {
                        e.target.value = "";
                        return;
                    }

                    e.target.value = val.slice(-1);

                    if (index < inputs.length - 1 && e.target.value) {
                        inputs[index + 1].focus();
                    }

                    let otp = Array.from(inputs).map(i => i.value).join("");

                    @this.set("otp", otp);
                });

                input.addEventListener("keydown", (e) => {
                    if (e.key === "Backspace" && !input.value && index > 0) {
                        inputs[index - 1].focus();
                    }
                });
            });
        });
    </script>
@endpush