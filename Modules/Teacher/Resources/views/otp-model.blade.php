<div x-data="{
    otpCode: @entangle('otpCode'),
    showOtpModal: @entangle('showOtpModal'),
    resendAvailableIn: @entangle('otpResendAvailableIn'),
    countdown: @entangle('otpResendAvailableIn'),
    init() {
        if (this.countdown > 0) {
            const interval = setInterval(() => {
                this.countdown--;
                if (this.countdown <= 0) {
                    clearInterval(interval);
                }
            }, 1000);
        }

        this.$watch('otpCode', (value) => {
            if (value.length === 6) {
                this.$wire.verifyOtp();
            }
        });
    }
}" x-show="showOtpModal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-md">
        <h3 class="text-lg font-medium text-gray-900 mb-4">
            {{ __('ms_lang.verify_email_change') }}
        </h3>

        <p class="text-sm text-gray-600 mb-4">
            {{ __('ms_lang.otp_sent_to', ['email' => $newEmail]) }}
        </p>

        <div class="mb-4">
            <label for="otp" class="block text-sm font-medium text-gray-700 mb-2">
                {{ __('ms_lang.enter_verification_code') }}
            </label>
            <input
                type="text"
                id="otp"
                x-model="otpCode"
                maxlength="6"
                pattern="[0-9]*"
                inputmode="numeric"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500"
                placeholder="000000"
                autocomplete="one-time-code"
            />
        </div>

        <div class="flex justify-between items-center mb-4">
            <button
                type="button"
                x-on:click="$wire.verifyOtp()"
                class="px-4 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700"
            >
                {{ __('ms_lang.verify') }}
            </button>

            <button
                type="button"
                x-on:click="$wire.resendOtp()"
                x-bind:disabled="countdown > 0"
                x-bind:class="countdown > 0 ? 'bg-gray-300 text-gray-500' : 'bg-gray-200 text-gray-700 hover:bg-gray-300'"
                class="px-4 py-2 rounded-md"
            >
                <span x-text="countdown > 0 ? `{{ __('ms_lang.resend_in') }} ${countdown}s` : '{{ __('ms_lang.resend_code') }}'"></span>
            </button>
        </div>

        <div class="text-xs text-gray-500 mb-4">
            {{ __('ms_lang.otp_expires_in', ['minutes' => 10]) }}
        </div>

        <button
            type="button"
            x-on:click="showOtpModal = false"
            class="text-sm text-gray-500 hover:text-gray-700"
        >
            {{ __('ms_lang.cancel') }}
        </button>
    </div>
</div>
