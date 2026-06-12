<div>
    <section class="email-verification-page py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 " >
                    @if (session()->has('success'))
                        <div class="alert alert-success text-center" role="alert">
                            {{ session('success') }}
                        </div>
                    @elseif (session()->has('error'))
                        <div class="alert alert-danger text-center" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="card shadow-sm p-4 text-center" style="background: #f1f0f0;">
                        <h4 class="mb-3 text-primary">
                            تم إرسال رابط تفعيل الايميل على بريدك:
                            <br>
                            <a href="https://{{ $email }}" target="_blank" rel="noopener noreferrer" class="d-inline-block text-break mt-2">{{ $email }}</a>
                        </h4>
                        <p class="text-muted">
                            اذهب إلى بريدك الإلكتروني واضغط على رابط التفعيل.
                        </p>

                        <div class="mt-4 d-flex flex-column align-items-center">
                            @if ($count > 0)
                                @if ($time_remaining > 0)
                                    <div id="timer" class="fs-4 text-success mb-3">{{ $time_remaining }}</div>
                                    <small class="text-muted">انتظر لإعادة الإرسال</small>
                                @else
                                    <button
                                        id="resendOtpBtn"
                                        wire:click="ResendOtp"
                                        wire:loading.attr="disabled"
                                        class="btn btn-outline-success d-flex align-items-center justify-content-center px-4 py-2"
                                    >
                                        <span wire:loading.remove>إعادة الإرسال</span>
                                        <div wire:loading wire:target="ResendOtp"
                                             class="spinner-border spinner-border-sm text-success ms-2"
                                             role="status">
                                            <span class="visually-hidden">جاري الإرسال...</span>
                                        </div>
                                    </button>
                                @endif
                            @else
                                <p class="text-danger mt-3">
                                    لقد تجاوزت الحد الأقصى للمحاولات. يرجى الاتصال بالدعم.
                                </p>
                            @endif
                        </div>

                        @if ($count >= 0)
                            <div class="mt-3">
                                <span>المحاولات المتبقية: </span>
                                <span class="{{ $count > 0 ? 'text-success fw-bold' : 'text-danger fw-bold' }}">{{ $count }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener("livewire:navigated", () => {
            startTimer();
        });

        function startTimer() {
            let remain = @json($time_remaining);
            const count = @json($count);
            const timerEl = document.getElementById("timer");
            let interval;

            if (window.otpTimerInterval) {
                clearInterval(window.otpTimerInterval);
            }

            if (count > 0 && remain > 0 && timerEl) {
                interval = setInterval(() => {
                    remain--;
                    timerEl.innerHTML = remain;
                    if (remain === 0) {
                        clearInterval(interval);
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
            const componentId = document.querySelector('[wire\\:id]')?.getAttribute('wire:id');
            const component = window.Livewire?.find(componentId);
            if (component) {
                component.call('resetTimer');
            }
        }

        document.addEventListener("start_timer", function () {
            startTimer();
        });
    </script>
</div>
