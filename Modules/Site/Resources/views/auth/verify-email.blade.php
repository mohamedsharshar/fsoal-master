@extends('site::layouts.master')


@section('styles')
<style>

    .otp-modal {
        padding-right: 0 !important;
    }

    .otp-modal .modal-dialog {
        max-width: 500px;
        margin: 1.75rem auto;
    }

    .otp-modal .modal-content {
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        border: none;
    }

    .otp-modal .modal-body {
        padding: 2.5rem;
    }

    .otp-title {
        text-align: center;
        margin-bottom: 1.5rem;
    }

    .otp-title i {
        font-size: 4rem;
        color: #667eea;
        margin-bottom: 20px;
        display: block;
    }

    .otp-title h2 {
        color: #333;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .otp-title h4 {
        color: #667eea;
        font-weight: 600;
        margin-bottom: 1rem;
        direction: ltr;
    }

    .otp-title p {
        color: #666;
        line-height: 1.6;
        margin-bottom: 1.5rem;
    }

    .otp-input-group {
        display: flex;
        gap: 10px;
        justify-content: center;
        margin-bottom: 1.5rem;
    }

    .otp-input {
        width: 50px;
        height: 60px;
        text-align: center;
        font-size: 1.5rem;
        font-weight: 600;
        border: 2px solid #ddd;
        border-radius: 8px;
        transition: all 0.3s;
    }

    .otp-input::-webkit-outer-spin-button,
    .otp-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .otp-input:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
    }

    .resend-text {
        text-align: center;
        margin: 1.5rem 0;
        color: #666;
    }

    .resend-link {
        color: #667eea;
        cursor: pointer;
        font-weight: 600;
        transition: color 0.3s;
    }

    .resend-link:hover {
        color: #5a67d8;
        text-decoration: underline;
    }

    .resend-link.disabled {
        color: #999;
        cursor: not-allowed;
        pointer-events: none;
    }

    #timer-container {
        display: block;
        margin-top: 0.5rem;
        font-weight: 600;
    }
    .alert {
        border-radius: 8px;
        padding: 12px 16px;
    }

    @media (max-width: 576px) {
        .otp-modal .modal-body {
            padding: 1.5rem;
        }

        .otp-input {
            width: 40px;
            height: 50px;
            font-size: 1.2rem;
        }
    }
</style>
@endsection
@section('content')

<div class="modal fade otp-modal show" id="otp-verification-modal" tabindex="-1" aria-hidden="true" style="display: block; padding-right: 0;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <div class="login-page-form-area">
                    <div class="otp-title">
                        <img src="{{ asset('site/assets/images/mail.gif') }}" alt="top">
                        <h2>تحقق من بريدك الإلكتروني</h2>
                        <h4 id="user-email">{{ session('email') ?? old('email') }}</h4>
                        <p>لقد أرسلنا رمز التحقق المكون من 6 أرقام إلى بريدك الإلكتروني. يرجى إدخال الرمز أدناه لتفعيل حسابك.</p>
                    </div>

                    <form action="{{ route('verification.verify') }}" method="POST" id="otpVerificationForm">
                        @csrf
                        <input type="hidden" name="email" value="{{ session('email') ?? old('email') }}">
                        <input type="hidden" name="otp" id="hiddenOtp">

                        <div class="otp-input-group">
                            <input type="number" min="0" max="9" class="form-control otp-input" maxlength="1" data-index="0">
                            <input type="number" min="0" max="9" class="form-control otp-input" maxlength="1" data-index="1">
                            <input type="number" min="0" max="9" class="form-control otp-input" maxlength="1" data-index="2">
                            <input type="number" min="0" max="9" class="form-control otp-input" maxlength="1" data-index="3">
                            <input type="number" min="0" max="9" class="form-control otp-input" maxlength="1" data-index="4">
                            <input type="number" min="0" max="9" class="form-control otp-input" maxlength="1" data-index="5">
                        </div>

                        @if ($errors->has('otp'))
                            <div class="alert alert-danger mt-3" id="otp-error">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <span id="otp-error-message">{{ $errors->first('otp') }}</span>
                            </div>
                        @else
                            <div class="alert alert-danger d-none mt-3" id="otp-error">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <span id="otp-error-message">الرمز غير صحيح أو منتهي الصلاحية</span>
                            </div>
                        @endif

                        @if (session('status'))
                            <div class="alert alert-success mt-3">
                                {{ session('status') }}
                            </div>
                        @endif

                        {{-- <div class="resend-text">
                            لم تستلم الرمز؟
                            <span class="resend-link" id="resend-otp">إعادة الإرسال</span>
                            <span id="timer-container" class="d-none">
                                يمكنك إعادة الإرسال خلال <span id="timer">(1:00)</span>
                            </span>
                        </div> --}}

                        <div class="resend-text">
                            لم تستلم الرمز؟
                            <span class="resend-link" id="resend-otp">إعادة الإرسال</span>
                            <div id="timer-container" class="d-none">
                                يمكنك إعادة الإرسال خلال <span id="timer">(01:00)</span>
                            </div>
                        </div>

                        <button type="submit" class="rts-btn d-block w-100 mt-3" id="verify-btn">
                            <i class="fas fa-check-circle me-2"></i>
                            تأكيد الحساب
                        </button>
                    </form>

                    <form id="resend-form" action="{{ route('verification.resend') }}" method="POST" class="d-none">
                        @csrf
                        <input type="hidden" name="email" value="{{ session('email') ?? old('email') }}">
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('js')
{{-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        const otpInputs = document.querySelectorAll('.otp-input');
        const hiddenOtp = document.getElementById('hiddenOtp');
        const form = document.getElementById('otpVerificationForm');
        const otpError = document.getElementById('otp-error');

        let timeLeft = 60; // 1 minute in seconds
        let timerInterval = null;
        let isTimerRunning = false;

        function moveToNextInput(currentInput) {
            const nextInput = currentInput.nextElementSibling;
            if (nextInput && currentInput.value !== '') {
                nextInput.focus();
            }

            updateHiddenOtp();
        }

        function moveToPrevInput(currentInput) {
            if (currentInput.value === '') {
                const prevInput = currentInput.previousElementSibling;
                if (prevInput) {
                    prevInput.focus();
                }
            }

            updateHiddenOtp();
        }

        function updateHiddenOtp() {
            let otpValue = '';
            otpInputs.forEach(input => {
                otpValue += input.value || '';
            });
            hiddenOtp.value = otpValue;

            if (otpValue.length === 6) {
                setTimeout(() => {
                    form.dispatchEvent(new Event('submit'));
                }, 500);
            }
        }

        otpInputs.forEach(input => {
            input.addEventListener('input', () => {
                if (input.value.length > 1) {
                    input.value = input.value.slice(0, 1);
                }

                if (input.value !== '') {
                    moveToNextInput(input);
                }

                otpError.classList.add('d-none');
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace') {
                    setTimeout(() => {
                        moveToPrevInput(input);
                    }, 10);
                }
            });

            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const pasteData = e.clipboardData.getData('text').slice(0, 6);

                for (let i = 0; i < pasteData.length; i++) {
                    if (otpInputs[i]) {
                        otpInputs[i].value = pasteData[i];
                    }
                }

                if (pasteData.length < 6) {
                    otpInputs[pasteData.length].focus();
                } else {
                    otpInputs[5].focus();
                }

                updateHiddenOtp();
            });
        });

        form.addEventListener('submit', function(e) {
            updateHiddenOtp();

            if (hiddenOtp.value.length !== 6) {
                e.preventDefault();
                otpError.classList.remove('d-none');
                document.getElementById('otp-error-message').textContent = 'الرجاء إدخال الرمز المكون من 6 أرقام';
            }
        });

        const resendOtp = document.getElementById('resend-otp');
        const timerContainer = document.getElementById('timer-container');
        const timerElement = document.getElementById('timer');
        const resendForm = document.getElementById('resend-form');

        let timeLeft = 60;
        let countdown;

        function startTimer() {
            resendOtp.classList.add('disabled');
            timerContainer.classList.remove('d-none');

            countdown = setInterval(() => {
                timeLeft--;

                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;
                timerElement.textContent = `(${minutes}:${seconds.toString().padStart(2, '0')})`;

                if (timeLeft <= 0) {
                    clearInterval(countdown);
                    resendOtp.classList.remove('disabled');
                    timerContainer.classList.add('d-none');
                    timeLeft = 60;
                }
            }, 1000);
        }

        startTimer();

        resendOtp.addEventListener('click', function() {
            if (!this.classList.contains('disabled')) {
                resendForm.submit();

                clearInterval(countdown);
                startTimer();

                alert('تم إرسال رمز التحقق مرة أخرى إلى بريدك الإلكتروني.');
            }
        });

        if (otpInputs[0]) {
            otpInputs[0].focus();
        }
    });
</script> --}}

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const otpInputs = document.querySelectorAll('.otp-input');
        const hiddenOtp = document.getElementById('hiddenOtp');
        const form = document.getElementById('otpVerificationForm');
        const otpError = document.getElementById('otp-error');
        const otpSuccess = document.getElementById('otp-success');
        const resendOtp = document.getElementById('resend-otp');
        const timerContainer = document.getElementById('timer-container');
        const timerElement = document.getElementById('timer');
        const verifyBtn = document.getElementById('verify-btn');

        let timeLeft = 60; // 1 minute in seconds
        let timerInterval = null;
        let isTimerRunning = false;

        // OTP Input Handling
        function moveToNextInput(currentInput) {
            const nextInput = currentInput.nextElementSibling;
            if (nextInput && currentInput.value !== '') {
                nextInput.focus();
            }
            updateHiddenOtp();
            clearErrors();
        }

        function moveToPrevInput(currentInput) {
            if (currentInput.value === '') {
                const prevInput = currentInput.previousElementSibling;
                if (prevInput) {
                    prevInput.focus();
                }
            }
            updateHiddenOtp();
        }

        function updateHiddenOtp() {
            let otpValue = '';
            otpInputs.forEach(input => {
                otpValue += input.value || '';
            });
            hiddenOtp.value = otpValue;

            // Auto submit when all 6 digits are entered
            if (otpValue.length === 6) {
                setTimeout(() => {
                    form.dispatchEvent(new Event('submit'));
                }, 500);
            }
        }

        function clearErrors() {
            otpError.classList.add('d-none');
            otpInputs.forEach(input => {
                input.classList.remove('error');
            });
        }

        function showError(message) {
            document.getElementById('otp-error-message').textContent = message;
            otpError.classList.remove('d-none');
            otpInputs.forEach(input => {
                input.classList.add('error');
            });

            // Clear error after 3 seconds
            setTimeout(() => {
                clearErrors();
            }, 3000);
        }

        function showSuccess(message) {
            document.getElementById('otp-success-message').textContent = message;
            otpSuccess.classList.remove('d-none');

            // Hide success message after 3 seconds
            setTimeout(() => {
                otpSuccess.classList.add('d-none');
            }, 3000);
        }

        // Timer Functions
        function startTimer() {
            if (isTimerRunning) return;

            isTimerRunning = true;
            timeLeft = 60;
            resendOtp.classList.add('disabled');
            timerContainer.classList.remove('d-none');

            timerInterval = setInterval(() => {
                timeLeft--;

                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;
                timerElement.textContent = `(${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')})`;

                if (timeLeft <= 0) {
                    clearInterval(timerInterval);
                    timerInterval = null;
                    isTimerRunning = false;
                    resendOtp.classList.remove('disabled');
                    timerContainer.classList.add('d-none');
                }
            }, 1000);
        }

        function resetTimer() {
            if (timerInterval) {
                clearInterval(timerInterval);
                timerInterval = null;
            }
            isTimerRunning = false;
            timeLeft = 60;
            resendOtp.classList.remove('disabled');
            timerContainer.classList.add('d-none');
        }

        // Event Listeners for OTP Inputs
        otpInputs.forEach((input, index) => {
            input.addEventListener('input', function(e) {
                // Only allow single digit
                if (this.value.length > 1) {
                    this.value = this.value.slice(-1);
                }

                // Remove non-numeric characters
                this.value = this.value.replace(/[^0-9]/g, '');

                if (this.value !== '') {
                    moveToNextInput(this);
                }
            });

            input.addEventListener('keydown', function(e) {
                // Handle backspace
                if (e.key === 'Backspace') {
                    setTimeout(() => {
                        moveToPrevInput(this);
                    }, 10);
                }

                // Handle arrow keys
                if (e.key === 'ArrowRight' && this.nextElementSibling) {
                    this.nextElementSibling.focus();
                }
                if (e.key === 'ArrowLeft' && this.previousElementSibling) {
                    this.previousElementSibling.focus();
                }
            });

            input.addEventListener('focus', function() {
                this.select();
            });

            input.addEventListener('paste', function(e) {
                e.preventDefault();
                const pasteData = e.clipboardData.getData('text').replace(/[^0-9]/g, '').slice(0, 6);

                // Clear all inputs first
                otpInputs.forEach(input => input.value = '');

                // Fill inputs with pasted data
                for (let i = 0; i < pasteData.length && i < 6; i++) {
                    if (otpInputs[i]) {
                        otpInputs[i].value = pasteData[i];
                    }
                }

                // Focus on next empty input or last input
                const nextEmptyIndex = pasteData.length < 6 ? pasteData.length : 5;
                if (otpInputs[nextEmptyIndex]) {
                    otpInputs[nextEmptyIndex].focus();
                }

                updateHiddenOtp();
            });
        });

        // Form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            updateHiddenOtp();

            if (hiddenOtp.value.length !== 6) {
                showError('الرجاء إدخال الرمز المكون من 6 أرقام');
                return;
            }

            // Show loading state
            verifyBtn.classList.add('loading');
            verifyBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>جاري التحقق...';
            verifyBtn.disabled = true;

            // Simulate API call (replace with actual submission)
            setTimeout(() => {
                // Reset button state
                verifyBtn.classList.remove('loading');
                verifyBtn.innerHTML = '<i class="fas fa-check-circle me-2"></i>تأكيد الحساب';
                verifyBtn.disabled = false;

                // Simulate random success/error for demo
                const isSuccess = Math.random() > 0.3;

                if (isSuccess) {
                    // Success
                    form.classList.add('success-animation');
                    showSuccess('تم تأكيد الحساب بنجاح! جاري تحويلك...');

                    setTimeout(() => {
                        alert('تم تأكيد الحساب بنجاح!');
                        // window.location.href = '/student/dashboard'; // Redirect on success
                    }, 2000);
                } else {
                    // Error
                    showError('الرمز غير صحيح أو منتهي الصلاحية');

                    // Clear inputs on error
                    otpInputs.forEach(input => input.value = '');
                    hiddenOtp.value = '';
                    otpInputs[0].focus();
                }
            }, 2000);
        });

        // Resend OTP
        resendOtp.addEventListener('click', function() {
            if (this.classList.contains('disabled')) return;

            // Simulate resend API call
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الإرسال...';

            setTimeout(() => {
                this.innerHTML = 'إعادة الإرسال';
                showSuccess('تم إرسال رمز التحقق مرة أخرى إلى بريدك الإلكتروني');

                // Clear current OTP
                otpInputs.forEach(input => input.value = '');
                hiddenOtp.value = '';
                otpInputs[0].focus();

                // Start timer
                startTimer();
            }, 1500);
        });

        // Initialize
        if (otpInputs[0]) {
            otpInputs[0].focus();
        }

        // Start initial timer
        startTimer();
    });
    </script>
@endsection
