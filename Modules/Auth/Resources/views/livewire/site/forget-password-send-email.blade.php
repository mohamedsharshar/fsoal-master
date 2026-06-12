<div>


                <div class="modal-header d-block">
                    <h5 class="modal-title" id="exampleModalLabel">هل نسيت كلمة المرور؟</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="login-page-form-area">
                        <h4 class="title">لإعادة ضبط كلمة المرور، يرجى إدخال عنوان البريد الإلكتروني المرتبط بحسابك</h4>

                        <form>
                            <div class="single-input-wrapper">
                                <label for="email">الرجاء إدخال البريد الإلكتروني المسجل</label>
                                <input id="email" wire:model="email" type="email" placeholder="" 
                                required />
                            @error('email') 
                                  <span class="text-danger ">{{ $message }}</span>                              
                            @enderror
                              </div>

              @if(session()->has('message'))
                  <div class="alert alert-success">
                      {{ session('message') }}
                  </div>
              @endif

                            <div class="btns-flx">



                              
<button type="submit"
        class="rts-btn d-block w-100"
        wire:click.prevent="sendEmail">
    <span wire:loading.remove wire:target="sendEmail">
        <i class="fal fa-globe"></i> إرسال 
    </span>

    <span wire:loading wire:target="sendEmail">
        <div class="spinner-border spinner-border-sm text-light" role="status"></div>
        جارى الارسال...
    </span>
</button>



                                {{-- <button type="button" wire:click="sendEmail" class="rts-btn d-block w-100">إرسال</button> --}}

                                <button type="submit" class="rts-btn text-dark btn-border d-block w-100" data-bs-toggle="modal" data-bs-target="#anotherway-modal" data-bs-dismiss="#forget-modal" aria-label="Close">المزيد</button>
                            </div>
                        </form>
                    </div>
                </div>



</div>
