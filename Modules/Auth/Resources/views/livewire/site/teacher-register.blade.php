<div>





    <div class="modal-header d-block">
        <h5 class="modal-title" id="exampleModalLabel">تسجيل حساب جديد كامعلم</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
        <div class="login-page-form-area">
            <h4 class="title mb-0">مرحبا بك في Talamiz Arena <img src="{{ asset('site/assets/images/kpop.gif') }}"
                    alt="" /></h4>
            <p>يرجى إكمال البيانات لإنشاء حسابك</p>


            <form>
                <div class="single-input-wrapper">
                    <label for="email">البريد الالكتروني</label>
                    <input id="email" wire:model.live="email" {{ $inputstatus }} type="email" placeholder="" required />
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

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


                <div class="fot-log d-block">

                    <div class="single-checkbox-filter">
                        <div class="check-box">
                            <input type="checkbox" wire:model="policy" id="type-11" />
                            <label for="type-11">أؤكد أنني أوافق على <a href="">الشروط
                                    والاحكام</a></label><br />
                        </div>
                        @error('policy')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="single-checkbox-filter">
                        <div class="check-box">
                            <input type="checkbox" wire:model="mailme" id="type-22" />
                            <label for="type-22">خليني أول من يعرف جديد <span class="text-blue"> Talamiz Arena </span>
                                أوافق على استلام الأخبار والعروض على بريدي الإلكتروني.
                            </label><br />
                        </div>
                    </div>



                </div>



                <button type="submit" class="rts-btn d-block w-100" wire:click.prevent="teacher_register">
                    <span wire:loading.remove wire:target="teacher_register">
                        <i class="fal fa-globe"></i> إنشاء حساب جديد
                    </span>

                    <span wire:loading wire:target="teacher_register">
                        <div class="spinner-border spinner-border-sm text-light" role="status"></div>
                        جارى الحفظ...
                    </span>
                </button>






                {{-- ========================================= --}}
                <div class="or-line">
                    <p>أو اشترك عن طريق</p>
                </div>

                <livewire:auth::social.social-btns googleAuthUserStatus="teacher-signup" />
                {{-- ============================================= --}}


            </form>

        </div>
    </div>





</div>