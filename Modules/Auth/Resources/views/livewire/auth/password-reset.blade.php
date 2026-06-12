{{--
<div class="row justify-content-center mb-4">
  <div class="col-lg-6 col-md-8">
    @if (session()->has('success'))
    <div class="alert alert-success text-center" role="alert">
      {{ session('success') }}
    </div>
    @endif
    @if (session()->has('error'))
    <div class="alert alert-danger text-center" role="alert">
      {{ session('error') }}
    </div>
    @endif
  </div>
</div> --}}






<div class="bg-gray section-padding login-registration-wrapper loder-form full-form bg-gray">
  <div class="container">
    <div class="row justify-content-center">


      {{-- ==============================step1===================================== --}}

      @if($linkValid)


        <div class="col-12 step  ">
          <div class="">
            <div class="login-page-form-area step-form-area">
              <div class="head-sign text-center col-12">
                <h5 class="modal-title" id="exampleModalLabel">اعادة تعيين كلمة السر</h5>
              </div>



              <div class="row justify-content-center">
                @if(session()->has('success'))
                  <div class="alert alert-success text-center" role="alert">
                    {{ session('message') }}
                  </div>
                @endif
                @if (session()->has('error'))
                  <div class="alert alert-danger text-center" role="alert">
                    {{ session('message') }}
                  </div>
                @endif
              </div>





              <form>
                <div class="row justify-content-center">


                  <div class="col-md-8 col-12">
                    <div class="single-input-wrapper">
                      <label for="password">كلمة المرور الجديدة</label>
                      <input id="password" wire:model.defer="newPass" class="pass-input" type="password" placeholder="" />
                      <span class="toggle-password fal fa-eye"></span>
                    </div>
                    @error('newPass') <div class="text-danger">{{ $message }}</div> @enderror
                  </div>

                  <div class="col-md-8 col-12">
                    <div class="single-input-wrapper">
                      <label for="newPass_confirmation">تأكيد كلمة المرور</label>
                      <input id="newPass_confirmation" class="pass-input text-dark" type="password"
                        wire:model.defer="newPass_confirmation">
                      <span class="toggle-password fal fa-eye"></span>
                    </div>
                    @error('newPass_confirmation') <div class="text-danger">{{ $message }}</div> @enderror
                  </div>




                  <div class="col-md-8 col-xs-12 mt--20 text-center">
                    <button type="button" wire:click="savenewpass" class="rts-btn d-inline-block w-100 next">
                      <span wire:loading.remove wire:target="savenewpass">
                        save new password
                      </span>

                      <span wire:loading wire:target="savenewpass">
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        save...
                      </span>
                    </button>



                  </div>
                </div>
              </form>

      @else
              <div class="col-12 step  ">
                <div class="">
                  <div class="login-page-form-area step-form-area">
                    <div class="head-sign text-center col-12">
                      <h5 class="modal-title" id="exampleModalLabel">عذراً الرابط غير صالح</h5>
                    </div>

                    <a href="{{route('home')}}" class="rts-btn d-inline-block w-100 next">
                      <span>
                        الصفحة الرئيسية
                      </span>
                    </a>
                  </div>
                </div>
              </div>
            @endif





          </div>
        </div>
      </div>

      {{-- ================================ step 2=================================================== --}}
    </div>
  </div>
</div>