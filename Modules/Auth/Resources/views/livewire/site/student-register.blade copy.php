<div>
    @if (!$showVerification)
        <div class="modal-header d-block">
            <h5 class="modal-title" id="studentSignModalLabel">تسجيل حساب جديد كطالب</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="login-page-form-area">
                <h4 class="title mb-0">مرحبا بك في Talamiz Arena <img src="{{ asset('site/assets/images/kpop.gif') }}"
                        alt="" /></h4>
                <p>يرجى إكمال البيانات لإنشاء حسابك</p>

                <form wire:submit.prevent="register" id="studentRegisterForm">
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
                        <input id="student_email" wire:model.live="email" {{$inputstatus ?? ''}} type="email" placeholder="أدخل بريدك الإلكتروني"
                            required />
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- <div class="single-input-wrapper">
                        <div style="position:relative;">
                        <label for="password">كلمة المرور <span class="text-danger">*</span></label>
                        <input id="password" class="pass-input" wire:model.live="password" type="password"
                            placeholder="أنشئ كلمة مرور قوية" required />
                        <span class="toggle-password fal fa-eye"></span>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div> -->
                    <div class="single-input-wrapper">
                    <div style="position:relative;">
                        <label for="password">كلمة المرور</label>
                        <input id="password" wire:model="password" class="pass-input" type="password" placeholder=""
                            required />
                        <span class="toggle-password fal fa-eye"></span>
                    </div>
                    @error('password')
                        <span class="text-danger">{{ $message }}</span>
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
                            @foreach ($stages as $stage)
                                <option value="{{ $stage->id }}">{{ $stage->getTranslation('name', 'ar') }}</option>
                            @endforeach
                        </select>
                        @error('stage_id')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="single-input-wrapper">
                        <label for="curriculum">المنهج الدراسي <span class="text-danger">*</span></label>
                        <select id="curriculum" wire:model.live="curriculum_id" class="form-select" required>
                            <option value="" selected>اختر منهجك الدراسي</option>
                            @foreach ($curriculums as $curriculum)
                                <option value="{{ $curriculum->id }}">{{ $curriculum->getTranslation('name', 'ar') }}
                                </option>
                            @endforeach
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

                    {{-- <button type="submit" id="create_account_btn" class="rts-btn d-block w-100">
                        <span wire:loading.remove wire:target="register">
                            <i class="fal fa-globe"></i> إنشاء حساب جديد
                        </span>
                        <span wire:loading wire:target="register">
                            <i class="fas fa-spinner fa-spin"></i> جارٍ إنشاء الحساب...
                        </span>
                    </button> --}}

                    <button type="submit" id="create_account_btn" class="rts-btn d-block w-100"
                            wire:loading.attr="disabled"
                            @if(!$isFormValid) disabled @endif
                            :class="{ 'btn-disabled': !@this.isFormValid }">
                        <span wire:loading.remove wire:target="register">
                            <i class="fal fa-globe"></i> إنشاء حساب جديد
                        </span>
                        <span wire:loading wire:target="register">
                            <i class="fas fa-spinner fa-spin"></i> جارٍ إنشاء الحساب...
                        </span>
                    </button>
                </form>
            </div>
        </div>
    @else
        <div class="modal-header d-block">
            <h5 class="modal-title">تفعيل الحساب</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="login-page-form-area">
                <h4 class="title mb-0">تفعيل حسابك</h4>
                <p>لقد أرسلنا رمز تحقق مكون من 6 أرقام إلى بريدك الإلكتروني:</p>
                <p class="fw-bold text-primary">{{ $email }}</p>

                <form wire:submit.prevent="verifyEmail">
                    <div class="single-input-wrapper">
                        <label for="verification_code">رمز التحقق <span class="text-danger">*</span></label>
                        <input id="verification_code" wire:model="verificationCode" type="text"
                            placeholder="أدخل الرمز المكون من 6 أرقام" maxlength="6" pattern="[0-9]{6}"
                            class="text-center fw-bold" required />
                        @error('verificationCode')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="rts-btn d-block w-100 mb-3">
                        <span wire:loading.remove wire:target="verifyEmail">
                            <i class="fal fa-check-circle"></i> تفعيل الحساب
                        </span>
                        <span wire:loading wire:target="verifyEmail">
                            <i class="fas fa-spinner fa-spin"></i> جارٍ التحقق...
                        </span>
                    </button>

                    <div class="text-center">
                        <p class="mb-2">لم تستلم الرمز؟</p>

                        @php
                            $this->calculateResendTimeout();
                        @endphp

                        @if ($resendDisabled)
                            <div class="alert alert-info">
                                @if ($resendTimeout > 120)
                                    لقد تجاوزت الحد الأقصى لعدد مرات الإرسال. يمكنك المحاولة مرة أخرى بعد ساعة.
                                @else
                                    يمكنك إعادة الإرسال بعد:
                                    <span id="countdown-timer">{{ gmdate('i:s', $resendTimeout) }}</span>
                                @endif
                            </div>
                        @else
                            <button type="button" wire:click="resendVerification"
                                class="btn btn-link text-primary p-0">
                                <span wire:loading.remove wire:target="resendVerification">
                                    <i class="fal fa-redo"></i> إعادة إرسال رمز التحقق
                                </span>
                                <span wire:loading wire:target="resendVerification">
                                    <i class="fas fa-spinner fa-spin"></i> جارٍ الإرسال...
                                </span>
                            </button>
                        @endif
                    </div>

                    @if (session()->has('message'))
                        <div class="alert alert-success mt-3">
                            <i class="fal fa-check-circle"></i> {{ session('message') }}
                        </div>
                    @endif
                </form>
            </div>
        </div>
        @if ($resendDisabled)
        <script>
            document.addEventListener('livewire:load', function() {
                let timeLeft = {{ $resendTimeout }};
                const timerElement = document.getElementById('countdown-timer');

                Livewire.on('resendEnabled', () => {
                    @this.set('resendDisabled', false);
                });

                if (timerElement) {
                    const countdown = setInterval(function() {
                        timeLeft--;

                        if (timeLeft <= 0) {
                            clearInterval(countdown);
                            timerElement.textContent = '00:00';
                            Livewire.emit('resendEnabled');
                        } else {
                            const minutes = Math.floor(timeLeft / 60);
                            const seconds = timeLeft % 60;
                            timerElement.textContent =
                                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                        }
                    }, 1000);
                }
            });
        </script>
        @endif
    @endif
</div>
