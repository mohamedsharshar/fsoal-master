<div>

<div class="d-flex align-items-center justify-content-center min-vh-100 bg-light">
    <div class="card shadow-lg border-0 rounded-lg login-card">
        <div class="card-body p-5">
            <div class="text-center mb-5">
                <h1 class="h3 fw-bold text-primary">{{ __('auth.login_title') }}</h1>
                <p class="text-muted">{{ __('auth.login_subtitle') }}</p>
            </div>

            <form wire:submit.prevent="login">
                <div class="form-floating mb-4">
                    <input wire:model.lazy="email_phone" type="text" class="form-control form-control-lg @error('email_phone') is-invalid @enderror" id="email" placeholder="{{ __('auth.email_phone') }}" required autofocus autocomplete="username">
                    <label for="email">{{ __('auth.email_phone') }}</label>
                    @error('email_phone')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-floating mb-4 position-relative">
                    <input wire:model.lazy="password" 
                           type="password" 
                           class="form-control form-control-lg @error('password') is-invalid @enderror" 
                           id="password" 
                           placeholder="{{ __('auth.password_label') }}" 
                           required 
                           autocomplete="current-password">
                    <label for="password">{{ __('auth.password_label') }}</label>

                    <button type="button" 
                            class="btn btn-sm btn-outline-secondary position-absolute top-50 end-0 translate-middle-y me-3 border-0 password-toggle" 
                            onclick="togglePasswordVisibility()" 
                            tabindex="-1">
                        <i class="bi bi-eye" id="passwordToggleIcon"></i>
                    </button>

                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-5">
                    <div class="form-check">
                        <input wire:model.lazy="remember" class="form-check-input" type="checkbox" value="" id="remember_me">
                        <label class="form-check-label text-muted" for="remember_me">
                            {{ __('auth.remember_me') }}
                        </label>
                    </div>
                    <a href="{{ route('password_request') }}" class="text-decoration-none text-primary fw-medium">{{ __('auth.forgot_password') }}</a>
                </div>

                <div class="d-grid mb-4">
                    <button type="submit" class="btn btn-primary btn-lg custom-btn-scale">
                        {{ __('auth.sign_in') }}
                    </button>
                </div>
            </form>

            <hr class="my-5">

            <div class="text-center">
                <p class="text-muted">
                    {{ __('auth.no_account') }}
                    <a href="{{ route('register') }}"  class="text-decoration-none text-primary fw-medium ms-1">{{ __('auth.sign_up') }}</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePasswordVisibility() {
        const passwordField = document.getElementById('password');
        const passwordToggleIcon = document.getElementById('passwordToggleIcon');
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            passwordToggleIcon.classList.remove('bi-eye');
            passwordToggleIcon.classList.add('bi-eye-slash');
        } else {
            passwordField.type = 'password';
            passwordToggleIcon.classList.remove('bi-eye-slash');
            passwordToggleIcon.classList.add('bi-eye');
        }
    }
</script>

<style>
    body {
        font-family: 'Inter', sans-serif; /* A modern, clean font */
        background-color: #f8f9fa;
    }

    .login-card {
        max-width: 450px;
        width: 90%;
        border-radius: 1rem;
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    }

    .login-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 3rem rgba(0,0,0,.175) !important;
    }

    .form-floating > .form-control-lg,
    .form-floating > .form-select-lg {
        height: calc(3.5rem + 2px);
        line-height: 1.25;
        padding-top: 1rem;
        padding-bottom: 1rem;
    }

    .form-floating > label {
        padding: 1rem .75rem;
    }

    .form-control:focus {
        border-color: #007bff;
        box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
    }

    .password-toggle {
        font-size: 1.1rem;
        color: #6c757d;
    }

    .password-toggle:hover {
        color: #007bff;
    }

    .custom-btn-scale {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }

    .custom-btn-scale:hover {
        transform: translateY(-2px);
        box-shadow: 0 .25rem .5rem rgba(0,0,0,.1);
    }
</style>
</div>