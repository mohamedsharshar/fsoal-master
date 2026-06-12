<div>
    <div class="modal-header d-block">
        <h5 class="modal-title" id="exampleModalLabel">{{ __('ms_lang.login_as_teacher') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    <div class="modal-body">
        <div class="login-page-form-area">
            <h4 class="title">{{ __('ms_lang.welcome_to_talamiz_arena') }} <img src="{{ asset('site/assets/images/kpop.gif') }}" alt="" /></h4>

            <form>
                <div class="single-input-wrapper">
                    <label for="email">{{ __('ms_lang.email') }}</label>
                    <input id="email" wire:model="email" type="email" placeholder="{{ __('ms_lang.enter_your_email') }}" required />
                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="single-input-wrapper">
                    <label for="password">{{ __('ms_lang.password') }}</label>
                    <input id="password" wire:model="password" class="pass-input" type="password" placeholder="{{ __('ms_lang.enter_password') }}" required />
                    <span class="toggle-password fal fa-eye"></span>
                    @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="fot-log">
                    <div class="single-checkbox-filter">
                        <div class="check-box">
                            <input type="checkbox" wire:model="rememberme" id="type-1" />
                            <label for="type-1">{{ __('ms_lang.remember_me') }}</label><br />
                        </div>
                    </div>

                    <a class="forget-pass" href="#" data-bs-toggle="modal" data-bs-target="#forget-modal" data-bs-dismiss="#teacher-login" aria-label="Close">{{ __('ms_lang.forgot_password') }}</a>
                </div>

                {{-- btn submit login --}}
                <button type="submit"
                        class="rts-btn d-block w-100"
                        wire:click.prevent="teacher_login">
                    <span wire:loading.remove wire:target="teacher_login">
                        <i class="fal fa-globe"></i> {{ __('ms_lang.login') }}
                    </span>
                    <span wire:loading wire:target="teacher_login">
                        <div class="spinner-border spinner-border-sm text-light" role="status"></div>
                        {{ __('ms_lang.logging_in') }}
                    </span>
                </button>

                <div class="las-fp">
                    {{ __('ms_lang.dont_have_account') }}
                    <a href="{{ route('teacher_signup') }}">{{ __('ms_lang.sign_up') }}</a>
                </div>

                <div class="or-line"><p>{{ __('ms_lang.or_sign_in_with') }}</p></div>

                <livewire:auth::social.social-btns googleAuthUserStatus="teacher-signup" />
            </form>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.querySelector('.toggle-password i');

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = "password";
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</div>
