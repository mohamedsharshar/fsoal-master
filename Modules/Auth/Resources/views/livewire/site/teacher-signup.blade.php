@section('title')
  @lang('ms_lang.register_as_teacher')
@endsection

<div class="container mx-auto w-50 ">

  <div class="modal-header d-block  mx-auto text-center ">
    <h5 class="modal-title" id="exampleModalLabel">@lang('ms_lang.register_as_teacher')</h5>

  </div>
  <div class="modal-body">
    <div class="login-page-form-area">
      <h4 class="title mb-0">@lang('ms_lang.welcome_to_talamiz_arena')
        <img src="https://fsoal.sys-web.net/site/assets/images/kpop.gif" alt="" />
      </h4>
      <p>@lang('ms_lang.please_fill_in_your_details_to_create_an_account')</p>


      <form>
        <div class="single-input-wrapper">
          <label for="email">@lang('ms_lang.email')</label>
          <input id="email" wire:model.live="email" type="email" {{ $inputstatus }} placeholder="" required />
          @error('email')
            <span class="text-danger">{{ $message }}</span>
          @enderror
        </div>

        <div class="single-input-wrapper">
          <div style="position:relative;">
            <label for="password">@lang('ms_lang.password')</label>
            <input id="password" wire:model="password" class="pass-input" type="password" placeholder="" required />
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
              <label for="type-11">@lang('ms_lang.i_agree_to_the_terms_and_conditions') <a
                  href="">@lang('ms_lang.terms_and_conditions')</a></label><br />
            </div>
            @error('policy')
              <span class="text-danger">{{ $message }}</span>
            @enderror
          </div>
          <div class="single-checkbox-filter">
            <div class="check-box">
              <input type="checkbox" wire:model="mailme" id="type-22" />
              <label for="type-22">@lang('ms_lang.let_me_know_new')<span class="text-blue">
                  @lang('ms_lang.talamiz_arena') </span>
                @lang('ms_lang.i_agree_to_receive_news_and_offers_by_email')
              </label><br />
            </div>
          </div>

        </div>


        <button type="submit" class="rts-btn d-block w-100" wire:click.prevent="teacher_register">
          <span wire:loading.remove wire:target="teacher_register">
            <i class="fal fa-globe"></i> @lang('ms_lang.create_new_account')
          </span>

          <span wire:loading wire:target="teacher_register">
            <div class="spinner-border spinner-border-sm text-light" role="status"></div>
            @lang('ms_lang.creating_new_account')...
          </span>
        </button>

        <div class="or-line">
          <p>@lang('ms_lang.or_sign_up_through')</p>
        </div>

        <livewire:auth::social.social-btns googleAuthUserStatus="teacher-signup" />
      </form>
    </div>

    </form>

    <div class="modal fade otp-modal" id="teacher-otp-modal" tabindex="-1" aria-labelledby="exampleModalLabel"
      aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">

          {{-- ========================form ==== --}}
          <livewire:auth::site.teacher-register-otp />
          {{-- ============end form ============ --}}

        </div>
      </div>
    </div>



  </div>
</div>

@push('scripts')

  <script>
    window.addEventListener('openModal_teacherOtp', () => {

      var teacherModal = bootstrap.Modal.getInstance(document.getElementById('teacher-sign'));
      if (teacherModal) {
        teacherModal.hide();
      }
      // افتح المودال الجديد
      var otpModal = new bootstrap.Modal(document.getElementById('teacher-otp-modal'));
      otpModal.show();
    });
  </script>

@endpush