<div>
    <div>
        <div class="modal-header d-block">
            <h5 class="modal-title" id="parentSignModalLabel">تسجيل حساب كولى امر</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
            <div class="login-page-form-area">
                <h4 class="title mb-0">
                    مرحبا بك في Talamiz Arena
                    <img src="{{ asset('site/assets/images/kpop.gif') }}" alt="" />
                </h4>
                <p>يرجى إكمال البيانات لإنشاء حسابك</p>

                {{-- form livewire --}}
                <form >

                @if (session()->has('success'))
                    <div class="alert alert-success mt-3">
                        {{ session('success') }}
                    </div>
                @endif
                    <div class="single-input-wrapper">
                        <label for="full_name">الاسم الكامل <span class="text-danger">*</span></label>
                        <input id="full_name" type="text" wire:model="full_name" placeholder="أدخل اسمك الكامل" />
                        @error('full_name') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="single-input-wrapper">
                        <label for="parent_email">البريد الإلكتروني <span class="text-danger">*</span></label>
                        <input id="parent_email" type="email" wire:model="email" {{$inputstatus ?? ''}} placeholder="أدخل بريدك الإلكتروني" />
                        @error('email') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    {{-- <div class="single-input-wrapper">
                        <label for="password">كلمة المرور</label>
                        <input id="password" class="pass-input" type="password" wire:model="password" placeholder="أنشئ كلمة مرور قوية" />
                        <span class="toggle-password fal fa-eye"></span>
                        @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div> --}}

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
                        <input id="date_of_birth" type="date" wire:model="date_of_birth" />
                        @error('date_of_birth') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="single-input-wrapper">
                        <label for="parent-gender">النوع</label>
                        <select id="parent-gender" wire:model="gender">
                            <option value="">اختر النوع</option>
                            <option value="male">ذكر</option>
                            <option value="female">أنثى</option>
                        </select>
                        @error('gender') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>



<button type="submit"
        class="rts-btn d-block w-100"
        wire:click.prevent="parent_register">
    <span wire:loading.remove wire:target="parent_register">
        <i class="fal fa-globe"></i> إنشاء حساب جديد
    </span>

    <span wire:loading wire:target="parent_register">
        <div class="spinner-border spinner-border-sm text-light" role="status"></div>
        جارى الحفظ...
    </span>
</button>





{{-- ========================================= --}}
                        <div class="or-line"><p>أو اشترك عن طريق</p></div>

                         {{-- <livewire:auth::social.social-btns  /> --}}
                         <livewire:auth::social.social-btns googleAuthUserStatus="parent-signup" />

{{-- ============================================= --}}





                    {{-- <button type="submit" id="create_account_btn" class="rts-btn d-block w-100">
                        <i class="fal fa-globe"></i> إنشاء حساب جديد
                    </button> --}}
                </form>

            </div>
        </div>
    </div>
</div>
