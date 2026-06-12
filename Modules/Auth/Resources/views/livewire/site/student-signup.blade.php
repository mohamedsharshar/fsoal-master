@section('title')
    @lang('ms_lang.register_as_student')
@endsection

<div class="container mx-auto w-50 ">

    <div class="modal-header d-block  mx-auto text-center ">
        <h5 class="modal-title" id="exampleModalLabel">@lang('ms_lang.register_as_student')</h5>

    </div>
    <div class="modal-body">
        <div class="login-page-form-area">
            <h4 class="title mb-0">@lang('ms_lang.welcome_to_talamiz_arena') <img
                    src="https://fsoal.sys-web.net/site/assets/images/kpop.gif" alt="" /></h4>
            <p>@lang('ms_lang.please_fill_in_your_details_to_create_an_account')</p>


            <form wire:submit.prevent="register">
                <div class="single-input-wrapper">
                    <label for="full_name">الاسم الكامل <span class="text-danger">*</span></label>
                    <input id="full_name" wire:model.live="full_name" type="text" placeholder="أدخل اسمك الكامل"
                        required />
                    @error('full_name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="single-input-wrapper">
                    <label for="student_email">@lang('ms_lang.email')<span class="text-danger">*</span></label>
                    <input id="student_email" wire:model.live="email" type="email" placeholder="@lang('ms_lang.email')"
                        required />
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>


                <div class="single-input-wrapper">
                    <div style="position:relative;">
                        <label for="password">@lang('ms_lang.password')<span class="text-danger">*</span></label>
                        <input id="password" class="pass-input" wire:model.live="password" type="password"
                            placeholder="@lang('ms_lang.create_strong_pswrd')" required />
                        <span class="toggle-password fal fa-eye"></span>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>


                <div class="single-input-wrapper">
                    <label for="date_of_birth">تاريخ الميلاد <span class="text-danger">*</span></label>
                    <input id="date_of_birth" wire:model.live="date_of_birth" type="date" required />
                    @error('date_of_birth')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="single-input-wrapper">
                    <label for="stage_id">@lang('ms_lang.stage')<span class="text-danger">*</span></label>
                    <select id="stage_id" wire:model.live="stage_id" class="form-select" required>
                        <option value="" selected>@lang('ms_lang.pick_your_stage')</option>
                        @if($stages && count($stages) > 0)
                            @foreach ($stages as $stage)
                                <option value="{{ $stage->id }}">{{ $stage->getTranslation('name', 'ar') }}</option>
                            @endforeach
                        @endif
                    </select>
                    @error('stage_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="single-input-wrapper">
                    <label for="curriculum">@lang('ms_lang.curriculum')<span class="text-danger">*</span></label>
                    <select id="curriculum" wire:model.live="curriculum_id" class="form-select" required>
                        <option value="" selected>@lang('ms_lang.pick_your_curriculum')</option>
                        @if($curriculums && count($curriculums) > 0)
                            @foreach ($curriculums as $curriculum)
                                <option value="{{ $curriculum->id }}">{{ $curriculum->getTranslation('name', 'ar') }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    @error('curriculum_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="single-input-wrapper">
                    <label for="student-gender">@lang('ms_lang.gender')</label>
                    <select id="student-gender" wire:model.live="gender" class="form-select">
                        <option value="">@lang('ms_lang.pick_your_gender')</option>
                        <option value="male">@lang('ms_lang.male')</option>
                        <option value="female">@lang('ms_lang.female')</option>
                    </select>
                    @error('gender')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="rts-btn d-block w-100" wire:loading.attr="disabled" @if (!$isFormValid)
                disabled @endif>
                    <span wire:loading.remove wire:target="register">
                        <i class="fal fa-globe"></i> @lang('ms_lang.create_new_account')                    </span>
                    <span wire:loading wire:target="register">
                        <i class="fas fa-spinner fa-spin"></i> @lang('ms_lang.creating_new_account')
                    </span>
                </button>




                {{-- ========================================= --}}
                <div class="or-line">
                    <p>@lang('ms_lang.or_sign_up_through')</p>
                </div>

                <livewire:auth::social.social-btns googleAuthUserStatus="student-signup" />
                {{-- ============================================= --}}

            </form>
        </div>

        <!-- Modal -->
        <div class="modal fade otp-modal" id="student-otp-modal" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">

                    {{-- ========================form ==== --}}
                    <livewire:auth::site.student-register-otp />
                    {{-- ============end form ============ --}}



                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')

    <script>

        window.addEventListener('openModal_studentOtp', () => {

            var studentModal = bootstrap.Modal.getInstance(document.getElementById('student-sign'));
            if (studentModal) {
                studentModal.hide();
            }
            // افتح المودال الجديد
            var otpModal = new bootstrap.Modal(document.getElementById('student-otp-modal'));
            otpModal.show();
        });
    </script>

@endpush