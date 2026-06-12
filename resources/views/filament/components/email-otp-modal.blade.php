<x-filament::modal
    id="email-otp-modal"
    width="2xl"
    :close-by-clicking-away="false"
    :close-button="false"
    >

    <x-slot name="heading">

    </x-slot>

    <div class="py-8 px-6" style="background-color: #f5f5f7;">
        <div class="text-center mb-6">
            <div class="mx-auto w-24 h-24 flex items-center justify-center">
                <img
                    src="{{ asset('site/assets/images/mail.gif') }}"
                    alt="email"
                    class="w-20 h-20"
                />
            </div>
        </div>

        <h2 class="text-center text-3xl font-bold text-gray-900 dark:text-white mb-4" style="font-family: 'Cairo', sans-serif;">
            تحقق من بريدك الإلكتروني
        </h2>

        <h4 class="text-center text-xl font-semibold text-gray-800 dark:text-gray-200 mb-5" style="font-family: 'Cairo', sans-serif;">
            {{ Auth::user()->email ?? 'AmirGaber0@gmail.com' }}
        </h4>

        <p class="text-center text-base text-gray-700 dark:text-gray-300 mb-8 max-w-2xl mx-auto leading-relaxed px-4" style="font-family: 'Cairo', sans-serif;">
            سيتم إرسال كود إلى بريدك الإلكتروني في 60 ثانية ، يرجى التحقق من ذلك. أيضًا ، إذا لم تجد البريد الإلكتروني ، تحقق من قسم البريد العشوائي.
        </p>

        <div class="mb-6">
            <div class="flex justify-center gap-3" style="direction: ltr">
                @foreach(range(0, 5) as $index)
                    <input
                        type="text"
                        maxlength="1"
                        inputmode="numeric"
                        pattern="[0-9]"
                        data-index="{{ $index }}"
                        placeholder="0"
                        class="otp-input-field text-center w-16 h-16 sm:w-20 sm:h-20 bg-white border-2 border-gray-300 rounded-2xl text-2xl font-bold text-gray-700 focus:border-purple-500 focus:ring-0 focus:outline-none dark:bg-gray-800 dark:text-white dark:border-gray-600 transition-all duration-200"
                        style="box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-radius: 12px; border-color: {{ $this->showError ? '#ef4444' : '#d1d5db' }};"
                        wire:model.live="otpDigits.{{ $index }}"
                        x-data
                        x-init="
                            $el.addEventListener('input', (e) => {
                                const value = e.target.value.replace(/\D/g, '');
                                e.target.value = value.slice(-1);

                                if (value) {
                                    @this.set('otpDigits.{{ $index }}', value);

                                    if ({{ $index }} < 5) {
                                        const nextInput = e.target.closest('.flex').querySelectorAll('.otp-input-field')[{{ $index + 1 }}];
                                        if (nextInput) {
                                            nextInput.focus();
                                            nextInput.select();
                                        }
                                    }
                                }
                            });

                            $el.addEventListener('keydown', (e) => {
                                if (e.key === 'Backspace') {
                                    if (!e.target.value && {{ $index }} > 0) {
                                        const prevInput = e.target.closest('.flex').querySelectorAll('.otp-input-field')[{{ $index - 1 }}];
                                        if (prevInput) {
                                            prevInput.focus();
                                            prevInput.select();
                                        }
                                    } else {
                                        e.target.value = '';
                                        @this.set('otpDigits.{{ $index }}', '');
                                    }
                                } else if (e.key === 'ArrowLeft' && {{ $index }} > 0) {
                                    e.preventDefault();
                                    const prevInput = e.target.closest('.flex').querySelectorAll('.otp-input-field')[{{ $index - 1 }}];
                                    if (prevInput) prevInput.focus();
                                } else if (e.key === 'ArrowRight' && {{ $index }} < 5) {
                                    e.preventDefault();
                                    const nextInput = e.target.closest('.flex').querySelectorAll('.otp-input-field')[{{ $index + 1 }}];
                                    if (nextInput) nextInput.focus();
                                }
                            });

                            $el.addEventListener('paste', (e) => {
                                e.preventDefault();
                                const pastedData = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6);
                                const inputs = e.target.closest('.flex').querySelectorAll('.otp-input-field');

                                pastedData.split('').forEach((char, idx) => {
                                    if (inputs[idx]) {
                                        inputs[idx].value = char;
                                        @this.set('otpDigits.' + idx, char);
                                    }
                                });

                                const lastFilledIndex = Math.min(pastedData.length - 1, 5);
                                if (inputs[lastFilledIndex]) {
                                    inputs[lastFilledIndex].focus();
                                }
                            });
                        "
                    />
                @endforeach
            </div>
        </div>
        @if ($this->showError)
            <div class="text-center mb-4">
                <p style="font-family: 'Cairo', sans-serif; color: #dc2626; font-size: 1rem; font-weight: 500;">
                    رمز غير صالح يُرجى المحاولة مرة أخرى
                </p>
            </div>
        @endif
        <div class="text-center mb-6">
            @if ($this->count > 0)
                @if ($this->time_remaining > 0)
                    <p class="text-gray-700 dark:text-gray-300 text-base" style="font-family: 'Cairo', sans-serif;">
                        لم تتلق الرمز ؟
                        <span class="text-gray-500">(<span id="timer_filament">{{ $this->time_remaining }}</span>)</span>
                    </p>
                @else
                    <p class="text-gray-700 dark:text-gray-300 text-base" style="font-family: 'Cairo', sans-serif;">
                        لم تتلق الرمز ؟
                        <button
                            type="button"
                            wire:click="resendVerificationCode"
                            wire:loading.attr="disabled"
                            class="text-blue-600 hover:text-blue-800 font-semibold underline focus:outline-none"
                            style="font-family: 'Cairo', sans-serif;">
                            <span wire:loading.remove wire:target="resendVerificationCode">
                                الإرسال مرة أخرى
                            </span>
                            <span wire:loading wire:target="resendVerificationCode">
                                جاري الإرسال...
                            </span>
                        </button>
                        @if ($this->count > 0)
                            <span class="text-gray-500">({{ $this->count }})</span>
                        @endif
                    </p>
                @endif
            @else
                <div class="text-center">
                    <p class="text-red-600 dark:text-red-400 text-sm" style="font-family: 'Cairo', sans-serif;">
                        لقد تجاوزت الحد الأقصى للمحاولات. يرجى المحاولة لاحقاً.
                    </p>
                </div>
            @endif
        </div>

        <div class="mb-4 flex justify-center">
            <button
                type="button"
                wire:click="verifyEmailCode"
                wire:loading.attr="disabled"
                class="py-2 px-24 text-white text-xl font-bold rounded-2xl transition-all duration-200 hover:opacity-90 disabled:opacity-50"
                style="background: linear-gradient(135deg, #7c3aed 0%, #6366f1 100%); font-family: 'Cairo', sans-serif; box-shadow: 0 4px 12px rgba(124, 58, 237, 0.3); border-radius: 16px; width: 250px;">
                <span wire:loading.remove wire:target="verifyEmailCode">
                    تأكيد
                </span>
                <span wire:loading wire:target="verifyEmailCode" class="flex items-center justify-center gap-2">
                    <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    جاري التحقق...
                </span>
            </button>
        </div>

        @if ($this->tries_count >= 0)
            <div class="text-center text-sm text-gray-600 dark:text-gray-400" style="font-family: 'Cairo', sans-serif;">
                المحاولات المتبقية:
                <span class="font-bold {{ $this->tries_count > 0 ? 'text-green-600' : 'text-red-600' }}">
                    {{ $this->tries_count }}
                </span>
            </div>
        @endif
    </div>

    <x-slot name="footer">
        {{-- Empty footer or add cancel button if needed --}}
    </x-slot>
</x-filament::modal>

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap');

    .otp-input-field::placeholder {
        color: #d1d5db;
        opacity: 0.5;
    }
</style>
@endpush

@script
<script>
    let filamentTimerInterval;

    function startTimerFilament() {
        let remain = $wire.time_remaining;
        const count = $wire.count;
        const timerEl = document.getElementById('timer_filament');

        if (filamentTimerInterval) {
            clearInterval(filamentTimerInterval);
        }

        if (count > 0 && remain > 0 && timerEl) {
            filamentTimerInterval = setInterval(() => {
                remain--;
                $wire.time_remaining = remain;

                const currentTimerEl = document.getElementById('timer_filament');
                if (currentTimerEl) {
                    currentTimerEl.textContent = remain;
                }

                if (remain <= 0) {
                    clearInterval(filamentTimerInterval);
                    $wire.call('handleTimerExpired');
                }
            }, 1000);
        }
    }

    $wire.on('start_timer_filament', () => {
        setTimeout(() => startTimerFilament(), 100);
    });

    $wire.on('open-modal', (event) => {
        if (event.id === 'email-otp-modal') {
            setTimeout(() => {
                const firstInput = document.querySelector('.otp-input-field');
                if (firstInput) {
                    firstInput.focus();
                    firstInput.select();
                }
            }, 200);
        }
    });

    $wire.on('focus-first-otp', () => {
        setTimeout(() => {
            const firstInput = document.querySelector('.otp-input-field');
            if (firstInput) {
                firstInput.focus();
                firstInput.select();
            }
        }, 100);
    });

    $wire.on('close-modal', (event) => {
        if (event.id === 'email-otp-modal' && filamentTimerInterval) {
            clearInterval(filamentTimerInterval);
        }
    });
</script>
@endscript
