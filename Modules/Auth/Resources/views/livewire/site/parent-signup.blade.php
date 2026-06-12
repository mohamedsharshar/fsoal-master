@section('title')
    @lang('ms_lang.register_as_parent')
@endsection

<div class="container mx-auto w-50 ">

    <div class="modal-header d-block  mx-auto text-center ">
        <h5 class="modal-title" id="exampleModalLabel">@lang('ms_lang.register_as_parent')</h5>
    </div>
    <div class="modal-body">
        <div class="login-page-form-area">
            <h4 class="title mb-0">@lang('ms_lang.welcome_to_talamiz_arena') <img
                    src="https://fsoal.sys-web.net/site/assets/images/kpop.gif" alt="" /></h4>
            <p>@lang('ms_lang.please_fill_in_your_details_to_create_an_account')</p>


            <form>

                @if (session()->has('success'))
                    <div class="alert alert-success mt-3">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="single-input-wrapper">
                    <label for="full_name">@lang('ms_lang.full_name') <span class="text-danger">*</span></label>
                    <input id="full_name" type="text" wire:model="full_name"
                        placeholder="@lang('ms_lang.enter_full_name')" />
                    @error('full_name') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="single-input-wrapper">
                    <label for="parent_email">@lang('ms_lang.email') <span class="text-danger">*</span></label>
                    <input id="parent_email" type="email" wire:model="email" {{$inputstatus ?? ''}}
                        placeholder="@lang('ms_lang.enter_email')" />
                    @error('email') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="single-input-wrapper">
                    <div style="position:relative;">
                        <label for="password">@lang('ms_lang.password') <span class="text-danger">*</span></label>
                        <input id="password" class="pass-input" wire:model.live="password" type="password"
                            placeholder="@lang('ms_lang.enter_password')" required />
                        <span class="toggle-password fal fa-eye"></span>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="single-input-wrapper">
                    <label for="date_of_birth">@lang('ms_lang.date_of_birth') <span class="text-danger">*</span></label>
                    <input id="date_of_birth" type="date" wire:model="date_of_birth" />
                    @error('date_of_birth') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>

                <div class="single-input-wrapper">
                    <label for="parent-gender">@lang('ms_lang.gender') <span class="text-danger">*</span></label>
                    <select id="parent-gender" wire:model="gender">
                        <option value="">@lang('ms_lang.select_gender')</option>
                        <option value="male">@lang('ms_lang.male')</option>
                        <option value="female">@lang('ms_lang.female')</option>
                    </select>
                    @error('gender') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>



                <button type="submit" class="rts-btn d-block w-100" wire:click.prevent="parent_register">
                    <span wire:loading.remove wire:target="parent_register">
                        <i class="fal fa-globe"></i> @lang('ms_lang.create_new_account')
                    </span>

                    <span wire:loading wire:target="parent_register">
                        <div class="spinner-border spinner-border-sm text-light" role="status"></div>
                        @lang('ms_lang.creating_new_account')...
                    </span>
                </button>





                {{-- ========================================= --}}
                <div class="or-line">
                    <p>@lang('ms_lang.or_sign_up_through')</p>
                </div>

                {{-- <livewire:auth::social.social-btns /> --}}
                <livewire:auth::social.social-btns googleAuthUserStatus="parent-signup" />

                {{-- ============================================= --}}
            </form>
        </div>


        <!-- Modal -->
        <div class="modal fade otp-modal" id="parent-otp-modal" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">

                    {{-- ========================form ==== --}}
                    <livewire:auth::site.parent-register-otp />
                    {{-- ============end form ============ --}}

                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')

    <script>

        window.addEventListener('openModal_parentOtp', () => {

            var parentModal = bootstrap.Modal.getInstance(document.getElementById('parent-sign'));
            if (parentModal) {
                parentModal.hide();
            }
            // افتح المودال الجديد
            var otpModal = new bootstrap.Modal(document.getElementById('parent-otp-modal'));
            otpModal.show();
        });
    </script>

@endpush