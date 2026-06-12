<div>
    {{-- @if (!$showVerification) --}}
        <div class="modal-header d-block">
            <h5 class="modal-title" id="studentSignModalLabel">تسجيل حساب جديد كطالب</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="login-page-form-area">
                <h4 class="title mb-0">مرحبا بك في Talamiz Arena <img src="{{ asset('site/assets/images/kpop.gif') }}"
                        alt="" /></h4>
                <p>يرجى إكمال البيانات لإنشاء حسابك</p>

                <form wire:submit.prevent="register" >
                    <div class="single-input-wrapper">
                        <label for="full_name">الاسم الكامل <span class="text-danger">*</span></label>
                        <input id="full_name" wire:model.live="full_name" type="text" placeholder="أدخل اسمك الكامل"
                            required />
                        @error('full_name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="single-input-wrapper">
                        <label for="student_email">البريد الإلكتروني <span class="text-danger">*</span></label>
                        <input id="student_email" wire:model.live="email" type="email"
                            placeholder="أدخل بريدك الإلكتروني" required />
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>


                   <div class="single-input-wrapper">
                        <div style="position:relative;">
                        <label for="password">كلمة المرور <span class="text-danger">*</span></label>
                        <input id="password" class="pass-input" wire:model.live="password" type="password"
                            placeholder="أنشئ كلمة مرور قوية" required />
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
                        <label for="stage_id">الصف الدراسي <span class="text-danger">*</span></label>
                        <select id="stage_id" wire:model.live="stage_id" class="form-select" required>
                            <option value="" selected>اختر صفك الدراسي</option>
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
                        <label for="curriculum">المنهج الدراسي <span class="text-danger">*</span></label>
                        <select id="curriculum" wire:model.live="curriculum_id" class="form-select" required>
                            <option value="" selected>اختر منهجك الدراسي</option>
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
                        <label for="student-gender">النوع</label>
                        <select id="student-gender" wire:model.live="gender" class="form-select">
                            <option value="">اختر النوع</option>
                            <option value="male">ذكر</option>
                            <option value="female">أنثى</option>
                        </select>
                        @error('gender')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit"  class="rts-btn d-block w-100"
                        wire:loading.attr="disabled" @if (!$isFormValid) disabled @endif>
                        <span wire:loading.remove wire:target="register">
                            <i class="fal fa-globe"></i> إنشاء حساب جديد
                        </span>
                        <span wire:loading wire:target="register">
                            <i class="fas fa-spinner fa-spin"></i> جارٍ إنشاء الحساب...
                        </span>
                    </button>




{{-- ========================================= --}}
                        <div class="or-line"><p>أو اشترك عن طريق</p></div>

                <livewire:auth::social.social-btns googleAuthUserStatus="student-signup" />
{{-- ============================================= --}}










                </form>
            </div>
        </div>

@endpush

@push('css')
<style>
    .otp-input-field {
        width: 45px;
        height: 45px;
        font-size: 18px;
        text-align: center;
        margin: 0 5px;
        border: 2px solid #ddd;
        border-radius: 5px;
        transition: border-color 0.3s;
    }

    .otp-input-field:focus {
        border-color: #0d6efd;
        outline: none;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }

    .rts-btn {
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s;
    }

    .rts-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
</style>
@endpush
