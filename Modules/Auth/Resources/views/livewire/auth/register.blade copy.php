<div>




  <div class="ray-steps">
    <div class="container">
      <ul>
        <li class="oncestep st-{{ $steps_status[1] }}">
          <div class="ico"><span>1</span><i class="fal fa-check"></i></div>
          <div class="text">تسجيل الايميل</div>
          <div class="line"><span></span></div>
        </li>

        <li class="once-step st-{{ $steps_status[2] }}">
          <div class="ico"><span>2</span><i class="fal fa-check"></i></div>
          <div class="text">رمز تحقق</div>
          <div class="line"><span></span></div>
        </li>

        <li class="once-step st-{{ $steps_status[3] }}">
          <div class="ico"><span>3</span><i class="fal fa-check"></i></div>
          <div class="text">معلومات شخصية</div>
          <div class="line"><span></span></div>
        </li>


        <li class="once-step st-{{ $steps_status[4] }}">
          <div class="ico"><span>4</span><i class="fal fa-check"></i></div>
          <div class="text">المواضيع</div>
          <div class="line"><span></span></div>
        </li>

        <li class="once-step st-{{ $steps_status[5] }}">
          <div class="ico"><span>5</span><i class="fal fa-check"></i></div>
          <div class="text">وسائط الملف الشخصي</div>
          <div class="line"><span></span></div>
        </li>

        <li class="once-step st-{{ $steps_status[6] }}">
          <div class="ico"><span>6</span><i class="fal fa-check"></i></div>
          <div class="text">سيرة ذاتية</div>
          <div class="line"><span></span></div>
        </li>

        <li class="once-step st-{{ $steps_status[7] }}">
          <div class="ico"><span>7</span><i class="fal fa-check"></i></div>
          <div class="text">تاكيد</div>
          <div class="line"><span></span></div>
        </li>
      </ul>
    </div>
  </div>

  <div class="bg-gray section-padding login-registration-wrapper loder-form full-form bg-gray">
    <div class="container">
      <div class="row justify-content-center">


        {{-- ==============================step1=====================================  --}}
        <div class="col-12 step {{$steps[1]}} ">
          <div class="">
            <div class="login-page-form-area step-form-area">
              <div class="head-sign">
                <h4 class="title">تسجيل كامعلم</h4>
                <p>ابدأ بإنشاء ملفك كمدرّس. سيتم حفظ تقدمك كلما تكمل قسماً. يمكنك العودة في أي وقت لإكمال التسجيل.</p>
              </div>


              <form wire:submit.prevent="saveEmail">
                <div class="row">



                  <div class="col-md-8 col-12">
                    <div class="form-group mb-4">
                      <label for="email">الايميل</label>
                      <input id="email" type="text" placeholder="write your email" name="email" wire:model.live="email" class="form-control @error('email') is-invalid @enderror" />

                      @error('email')
                      <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>


                         <div class="col-md-8 col-12">
                             <div class="single-input-wrapper">
                                    <label for="password">كلمة المرور</label>
                                    <input id="password" class="pass-input text-dark" type="password" wire:model="password">

                                    <span class="toggle-password fal fa-eye"></span>
                                </div>
                       @error('password')
                      <div class="text-danger">{{ $message }}</div>
                      @enderror
                  </div>


                  <div class="col-md-8 col-xs-12 mt--20 text-center">
                    <div class="btns-flx">
                      <button type="submit" class="rts-btn d-inline-block w-100 next">
                        <span wire:loading.remove wire:target="saveEmail">
                          send email verification link and OTP
                        </span>

                        <span wire:loading wire:target="saveEmail">
                          <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                          Loading...
                        </span>
                      </button>
                    </div>
                  </div>
                </div>
              </form>

            </div>
          </div>
        </div>

        {{-- ================================  step 2=================================================== --}}

        <!-- Content Step  -->
        <div class="col-12 step {{$steps[2]}} ">
          <div class="">


            <div class="login-page-form-area step-form-area">

              <div class="otp-title">
                <img src="{{asset('auth/assets/images/ver.gif')}}" alt="top">
                <h2>تحقق من بريدك الالكترونى</h2>
                {{-- <h4>+966 50 000 0000</h4> --}}
                <p>سيتم إرسال رابط استكمال استكمال التسجيل وكود التحقق إلى بريدك الالكترونى خلال 60 ثانية، يرجى التحقق من ذلك.
                  أيضًا، قم بالضغط على الرابط او استخدم كود التحقق لأستكمال التسجيل أو أعد المحاولة لاحقًا.</p>



                <form>



                  <div class="d-flex otp-input docode" style="direction: ltr">
                    <input type="text" maxlength="1" inputmode="numeric" class="form-control otp-input-field text-center" />
                    <input type="text" maxlength="1" inputmode="numeric" class="form-control otp-input-field text-center" />
                    <input type="text" maxlength="1" inputmode="numeric" class="form-control otp-input-field text-center" />
                    <input type="text" maxlength="1" inputmode="numeric" class="form-control otp-input-field text-center" />
                    <input type="text" maxlength="1" inputmode="numeric" class="form-control otp-input-field text-center" />
                    <input type="text" maxlength="1" inputmode="numeric" class="form-control otp-input-field text-center" />
                  </div>


                  <div class="resend-text">
                    {{-- لم تتلق الرمز ؟
                    <span class="resend-link" onclick="resendOTP()">الارسال مرة اخري</span>
                   --}}
                    {{-- ============================================== --}}
                    <div class="mt-4 d-flex flex-column align-items-center " wire:ignore.self>

                      <div class="fs-4 text-success mb-3 mt-3" id="timer_div">
                        <span id="timer"></span>
                        <br>
                        {{-- <small class="text-muted" id="text1">انتظر لإعادة الإرسال</small> --}}
                      </div>

                      @if ($count > 0)
                      @if ($time_remaining > 0)

                      @else

                      <button id="resendOtpBtn" wire:click.prevent="ResendOtp" wire:loading.attr="disabled" class="btn btn-outline-success d-flex align-items-center justify-content-center px-4 py-2">
                        <span>إعادة الإرسال</span>
                        <div wire:loading wire:target="ResendOtp" class="spinner-border spinner-border-sm text-success ms-2" role="status">
                          <span class="visually-hidden">جاري الإرسال...</span>
                        </div>
                      </button>
                      @endif
                      @else
                      <p class="text-danger mt-3">
                        لقد تجاوزت الحد الأقصى للمحاولات خلال هذه الساعة. يرجى المحاولة فى وقت لاحق.
                      </p>
                      @endif

                      <div class="d-flex justify-content-center mt-3 text-danger">
                        @error('otp') {{ $message }} @enderror
                      </div>

                    </div>
                    {{-- ============================================== --}}
                    {{-- <span id="timer" class="expired">Code expired</span> --}}
                  </div>

                  <button type="button" wire:click="verifyOtp" wire:loading.attr="disabled" {{ $otpBtn }} class="rts-btn d-block w-100 next">

                    <span wire:loading wire:target="verifyOtp" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                    تأكيد
                  </button>


                </form>


                {{-- ========================================== --}}

                @if ($count >= 0)
                <div class="mt-3 col-12 text-center">
                  <span>المحاولات المتبقية: </span>
                  <span class="{{ $count > 0 ? 'text-success fw-bold' : 'text-danger fw-bold' }}">{{ $count }}</span>
                </div>
                @endif
                {{-- ===================================== --}}

              </div>
            </div>


          </div>
        </div>

        {{-- =================================step3==================================  --}}
        <div class="col-12 step {{$steps[3]}}">
          <div class="">
            <div class="login-page-form-area step-form-area">
              <div class="head-sign">
                <h4 class="title">تسجيل كامعلم</h4>
                <p>ابدأ بإنشاء ملفك كمدرّس. سيتم حفظ تقدمك كلما تكمل قسماً. يمكنك العودة في أي وقت لإكمال التسجيل.</p>
              </div>

              <form wire:submit.prevent="savePersonalInfo">
                <div class="row">
                  <div class="col-md-6 col-12">
                    <div class="form-group mb-4">
                      <label for="fname">الاسم بالعربية</label>
                      <input id="fname" type="text" placeholder="" wire:model.live="name" class="form-control @error('name') is_invalid @enderror" />
                      @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                  </div>

                  <div class="col-md-6 col-12">
                    <div class="form-group mb-4">
                      <label for="lname">الاسم الاخير</label>
                      <input id="lname" type="text" placeholder="" wire:model.live="lname" class="form-control @error('lname') is_invalid @enderror" />
                      @error('lname') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                  </div>

                  <div class="col-md-6 col-12">
                    <div class="form-group mb-4" wire:ignore>
                      <label for="phone">رقم الجوال</label>
                      <input id="phone" type="tel" placeholder="" wire:model.live="phone" class="form-control @error('phone') is_invalid @enderror" />
                    </div>
                    @error('phone') <span class="text-danger">{{ $message }}</span> @enderror

                  </div>

                  <div class="col-md-6 col-12">
                    <div class="form-group mb-4">
                      <label for="email">البريد الالكتروني</label>
                      <input id="email" type="email" disabled placeholder="" wire:model.live="email" class="form-control @error('email') is_invalid @enderror" />
                      @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                  </div>

                  <div class="col-md-6 col-12">
                    <div class="form-group mb-4">
                      <label>النوع</label>
                      <select wire:model.live="gender" class="form-control @error('gender') is_invalid @enderror">
                        <option value="">اختر</option>
                        <option value="male">ذكر</option>
                        <option value="female">انثى</option>
                      </select>
                      @error('gender') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                  </div>

                  <div class="col-md-6 col-12">
                    <div class="form-group mb-4">
                      <label>الدور الوظيفي</label>
                      <select wire:model.live="role_id" class="form-control @error('role_id') is_invalid @enderror">
                        <option value="">اختر</option>
                        <option value="3" class="selected">معلم</option>
                        {{-- <option value="4" disabled>طالب</option> --}}
                      </select>
                      @error('role_id') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                  </div>


                  <div class="col-md-6 col-12">
                    <div class="form-group mb-4" wire:ignore>
                      <label>بلد الإقامة</label>
                      <select id="countrySelect" wire:model="country_id" class="form-control" style="width: 100%;">
                        <option value="">اختر</option>
                        @foreach($countries as $country)
                        <option value="{{ $country->id }}" @if($country_id==$country->id) selected @endif>
                          {{ app()->getLocale() == 'ar' ? $country->name : $country->name_en }}
                        </option>
                        @endforeach
                      </select>
                      @error('country_id') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                  </div>

                  <div class="col-md-6 col-12">
                    <div class="form-group mb-4" wire:ignore>
                      <label>الجنسية</label>
                      <select id="nationalitySelect" wire:model="country_id" class="form-control" style="width: 100%;">
                        <option value="">اختر</option>
                        @foreach($countries as $country)
                        <option value="{{ $country->id }}" @if($nationality_id==$country->id) selected @endif>
                          {{ app()->getLocale() == 'ar' ? $country->nationality : $country->nationality_en }}
                        </option>
                        @endforeach
                      </select>
                      @error('nationality_id') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                  </div>

                  <!-- JS -->






                  <div class="col-lg-12">
                    <div class="form-group mb-4">
                      <label for="identity_file">صورة الهوية</label>
                      <div class="custom-file d-flex align-items-center border rounded p-2 position-relative">

                        <!-- File Input -->
                        <input type="file" accept="image/*" id="identity_file" wire:model="identity_file" class="d-none" onchange="document.getElementById('file-upload-filename').innerText = 
                            this.files[0]?.name ?? ''">

                        <!-- Filename display -->
                        <div class="flex-grow-1">
                          <span id="file-upload-filename" class="text-muted">لم يتم اختيار ملف</span>
                        </div>

                        <!-- Upload button -->
                        <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('identity_file').click()">
                          <i class="fal fa-upload"></i>
                        </button>
                      </div>

                      <!-- Preview -->
                      @if ($identity_file_old)
                      <div class="mt-3 position-relative d-inline-block">
                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 start-0" style="border-radius: 50%;" wire:click="$set('identity_file_old', null)">
                          ✕
                        </button>
                        <img src="{{ asset('uploads/'.$identity_file_old) }}" width="120" height="120" class="border rounded" />

                      </div>
                      @elseif($identity_file)
                      <div class="mt-3 position-relative d-inline-block">
                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 start-0" style="border-radius: 50%;" wire:click="$set('identity_file', null)">
                          ✕
                        </button>
                        <img src="{{ $identity_file->temporaryUrl() }}" width="120" height="120" class="border rounded" />
                      </div>
                      @else  

                     @error('identity_file')
                      <div class="text-danger mt-1">{{ $message }}</div>
                      @enderror

                      @endif

                      <!-- Upload Progress -->
                      <div wire:loading wire:target="identity_file" class="mt-2">
                        <div class="progress">
                          <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%" id="uploadProgress">
                            0%
                          </div>
                        </div>
                      </div>

                      {{-- @error('identity_file')
                      <div class="text-danger mt-1">{{ $message }}</div>
                      @enderror --}}
                    </div>
                  </div>

                  <script>
                    document.addEventListener('livewire-upload-progress', event => {
                      let progress = event.detail.progress;
                      let bar = document.getElementById('uploadProgress');
                      if (bar) {
                        bar.style.width = progress + '%';
                        bar.innerText = progress + '%';
                      }
                    });

                  </script>





                  <div class="col-md-12 col-xs-12 mt--20 text-center">
                    <div class="btns-flx">
                      <button type="submit" class="rts-btn d-inline-block w-100 next" wire:loading.attr="disabled">
                        <span wire:loading.remove>حفظ البيانات</span>
                        <span wire:loading>
                          <i class="fa fa-spinner fa-spin"></i> جاري الحفظ...
                        </span>
                      </button>
                      {{-- <button type="button" wire:click.prevent="prevStep(3)" class="rts-btn btn-border d-inline-block w-100 prev">السابق</button> --}}
                    </div>
                  </div>
                </div>
              </form>



            </div>
          </div>
        </div>

        {{-- =====================================step4============================================== --}}


      <div class="col-12 step {{$steps[4]}}">
  <div class="">
    <div class="login-page-form-area step-form-area">
      <div class="head-sign">
        <h4 class="title">{{ __('auth.register_as_teacher') }}</h4>
        <p>{{ __('auth.register_teacher_description') }}</p>
      </div>

      <form>
        <div class="row">

          <div class="container mt-5">

            @foreach($inputs as $index => $input)
            <div class="row border shadow p-3 mb-3 bg-white rounded" style="">
              {{-- الصف الدراسى --}}
              <div class="col-12">
                <a wire:click="removeInput({{ $index }},{{$input['id'] ?? '0' }})" class="btn btn-danger text-white" style="float:left">
                  {{ __('auth.delete') }}
                </a>
              </div>

              <div class="col-md-6 form-group">
                <div class="p-0 m-0" wire:ignore>
                  <label>{{ __('auth.select_stage') }}</label>
                  <select wire:model="inputs.{{ $index }}.stage_id" class="form-control p-0" id="stage-select{{ $index }}">
                    <option value="">{{ __('auth.choose') }}</option>
                    @foreach($stages as $stage)
                    <option value="{{ $stage->id }}">{{ $stage->name }}</option>
                    @endforeach
                  </select>
                </div>
                @error("inputs.$index.stage_id")
                <span class="text-danger p-0 m-0">{{ $message }}</span>
                @enderror
              </div>

              {{-- المنهج الدراسى --}}
              <div class="col-md-6 form-group">
                <div class="p-0 m-0" wire:ignore>
                  <label>{{ __('auth.select_curriculum') }}</label>
                  <select wire:model="inputs.{{ $index }}.curriculum_id" class="form-control p-0 select2-curriculum" id="curriculum-select{{ $index }}">
                    <option value="">{{ __('auth.choose') }}</option>
                    @foreach($curriculums as $curriculum)
                    <option value="{{ $curriculum->id }}">{{ $curriculum->name }}</option>
                    @endforeach
                  </select>
                </div>
                @error("inputs.$index.curriculum_id")
                <span class="text-danger p-0 m-0">{{ $message }}</span>
                @enderror
              </div>

              {{-- المادة الدراسية --}}
              <div class="col-md-6 form-group">
                <div class="p-0 m-0" wire:ignore>
                  <label>{{ __('auth.select_subject') }}</label>
                  <select wire:model="inputs.{{ $index }}.subject_id" class="form-control p-0 select2-subject" id="subject-select{{ $index }}">
                    <option value="">{{ __('auth.choose') }}</option>
                    @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                    @endforeach
                  </select>
                </div>
                @error("inputs.$index.subject_id")
                <span class="text-danger p-0 m-0">{{ $message }}</span>
                @enderror
              </div>

              {{-- اللغة --}}
              <div class="col-md-6 form-group">
                <div class="p-0 m-0" wire:ignore>
                  <label>{{ __('auth.select_language') }}</label>
                  <select wire:model="inputs.{{ $index }}.lang_id" class="form-control p-0 select2-lang" id="lang-select{{ $index }}">
                    <option value="">{{ __('auth.choose') }}</option>
                    @foreach($countries as $lang)
                    <option value="{{ $lang->id }}">{{ $lang->lang.'-'.$lang->name }}</option>
                    @endforeach
                  </select>
                </div>
                @error("inputs.$index.lang_id")
                <span class="text-danger p-0 m-0">{{ $message }}</span>
                @enderror
              </div>
            </div>
            @endforeach

            <a wire:click="addInput" class="btn btn-primary text-white">
              {{ __('auth.add_new') }}
            </a>
          </div>

          <div class="col-md-12 col-xs-12 mt--20 text-center">
            <div class="btns-flx">
              <button type="button" wire:click="savestep4" class="rts-btn d-inline-block w-100 next" wire:loading.attr="disabled">
                <span wire:loading.remove>{{ __('auth.save_data') }}</span>
                <span wire:loading>
                  <i class="fa fa-spinner fa-spin"></i> {{ __('auth.saving') }}
                </span>
              </button>

              <button type="button" wire:click.prevent="prevStep(3)" class="rts-btn btn-border d-inline-block w-100 prev">
                {{ __('auth.previous') }}
              </button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
      </div>





        {{-- =================================step5============================================== --}}

        <!-- Content Step  -->
    
    <div class="col-12 step  {{$steps[5]}}">
          <div class="">
            <div class="login-page-form-area step-form-area">
              <div class="head-sign">
                <h4 class="title">الصورة الشخصية</h4>
                <p>عزز ملفك الشخصي المهني بصورة حديثة للملف الشخصي، وفيديو تعريفي عن نفسك، وسيرة ذاتية مختصرة.</p>
              </div>

              <form>
                <div class="row">
                  <div class="col-md-12 col-12">
                    <div class="form-group mb-4">
                      <div class="avtar-pio">
                        <div class="avr-img">


                          @if ($img)
                          <img id="profileImage" src="{{ $img->temporaryUrl() }}" alt="">
                          @elseif($img_old)
                          <img id="profileImage" src="{{img_chk_exist($img_old)}}" alt="">
                          @endif



                        </div>

                        <div class="avr-text">
                          <h2> {{$user->username ?? 'talamizarena'}} <img src="{{asset('auth/assets/images/flag.png')}}" alt=""></h2>

                          @php
                    $subjects = [];
                    $langs = [];
                    $curriculums = [];
                    $stages = [];

                    $data = App\Models\UserCurriculumSubject::with(['subject','lang','curriculum','stage'])
                        ->where('user_id', $user?->id)
                        ->get();

                    if($data->count() > 0){
                        foreach($data as $d){
                            if($d->subject) $subjects[] = $d->subject;
                            if($d->lang) $langs[] = $d->lang;
                            if($d->curriculum) $curriculums[] = $d->curriculum;
                            if($d->stage) $stages[] = $d->stage;
                        }
                    }




                          @endphp

                          <p>
                            @php
                            if(count($subjects) > 0){
                            echo ' يدرس ';
                            foreach($subjects as $subject){
                            echo $subject->name.', ';
                            }
                            }
                            @endphp
                            <br>
                            @php
                            if(count($langs) > 0){
                            echo ' يتحدث ';
                            foreach($langs as $lang){
                            echo $lang->name.'-'.$lang->lang.', ';
                            }
                            }
                            @endphp
                            <br>
                            @php
                            if(count($stages) > 0){
                            echo ' يدرس ';
                            foreach($stages as $stage){
                            echo $stage->name.', ';
                            }
                            }
                            @endphp
                          </p>
                          <div class="upload-btn-wrapper">
                            <label for="upload" class="rts-btn d-inline-block w-100 btn-border">رفع الصورة</label>
                            <input type="file" wire:model.live="img" name="myfile" id="upload" />
                            @error('img')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                          </div>
                        </div>
                      </div>
                      <div class="form-group mb-4">
                        <label for="jop">مقاسات مختلفة</label>
                        <div class="extra-sizes">
                          @if ($img)
                          <img id="thumb1" src="{{$img->temporaryUrl()}}" alt="thumb">
                          @elseif($img_old)
                          <img id="thumb1" src="{{img_chk_exist($img_old)}}" alt="thumb">
                          @endif

                          @if ($img)
                          <img id="thumb2" src="{{$img->temporaryUrl()}}" alt="thumb">
                          @elseif($img_old)
                          <img id="thumb2" src="{{img_chk_exist($img_old)}}" alt="thumb">
                          @endif

                          @if ($img)
                          <img id="thumb3" src="{{$img->temporaryUrl()}}" alt="thumb">
                          @elseif($img_old)
                          <img id="thumb3" src="{{img_chk_exist($img_old)}}" alt="thumb">
                          @endif
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="form-group mb-4">
                      <label class="file">
                        <label for="jop">فيديو مقدمة</label>
                        {{-- class="custom-file"--}}
                        <div>
                          <input type="text" wire:model.live="video_link" name="video" id="video-upload" required="" />
                          <div class="custom-file-filename">
                            {{-- <span id="video-upload-filename"></span></div>
                          <button><i class="fal fa-upload"></i></button> --}}
                            @error('video_link')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror

                          </div>
                      </label>
                    </div>
                  </div>
                  <div class="col-md-12 col-12">
                    <div class="form-group mb-4">

                      <label for="country">السيرة الذاتيه</label>
                      <textarea wire:model.live="bio" id="w3review" class="form-control textarea-control" 
                      name="w3review" rows="4" cols="50" placeholder="اضف وصفآ موجزآ و خبرتك العملية و نقاط قوتك الرئيسية كمحترف"></textarea>

                      @error('bio')
                      <span class="text-danger">{{ $message }}</span>
                      @enderror

                    </div>
                  </div>
                  <div class="col-lg-12">
                    <div class="form-group mb-4">
                      <label>ماتحتاجة صورتك</label>
                      <div class="cond">
                        <div class="images">
                          <div class="image">
                            @if ($img)
                            <img src="{{$img->temporaryUrl()}}" alt="">
                            @elseif($img_old)
                            <img src="{{img_chk_exist($img_old)}}" alt="">
                            @endif
                          </div>
                          <div class="image">
                            @if ($img)
                            <img src="{{$img->temporaryUrl()}}" alt="">
                            @elseif($img_old)
                            <img src="{{img_chk_exist($img_old)}}" alt="">
                            @endif
                          </div>
                          <div class="image">
                            @if ($img)
                            <img src="{{$img->temporaryUrl()}}" alt="">
                            @elseif($img_old)
                            <img src="{{img_chk_exist($img_old)}}" alt="">
                            @endif
                          </div>
                        </div>
                        <ul>
                          <li>عليك أن تنظر إلى الأمام</li>
                          <li>على الصورة ان تظهر الوجه والكتفين</li>
                          <li>عليك أن تبدو متمركزًا ومستقيمًا</li>
                          <li>تأكد من ظهور عينيك ووجهك بشكل كامل (باستثناء الضرورات الدينية)</li>
                          <li>تجنب ظهور شخص آخر غيرك في الصورة</li>
                          <li>استخدم صورة ملونة بدقة عالية وبدون مرشحات</li>
                          <li>تجنب وضع الشعارات او معلومات التواصل</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-12 col-xs-12 mt--20 text-center">
                    <div class="btns-flx">

                      {{-- <button name="submit" wire:click="saveStep5"  type="button" id="submit" class="rts-btn d-inline-block w-100 next"> حفظ البيانات</button> --}}

                      <button type="button" wire:click="savestep5" class="rts-btn d-inline-block w-100 next" wire:loading.attr="disabled">
                        <span wire:loading.remove>حفظ البيانات</span>
                        <span wire:loading>
                          <i class="fa fa-spinner fa-spin"></i> جاري الحفظ...
                        </span>
                      </button>


                      <button name="submit" wire:click="prevStep(4)" type="button" id="submit" class="rts-btn btn-border d-inline-block w-100 prev"> السابق</button>

                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>








        {{-- =============================== step6======================================================= --}}




        <!-- Content Step  -->
        <div class="col-12 step {{ $steps[6] }}" >
          <div class="">
            <div class="login-page-form-area step-form-area">
              <div class="head-sign">
                <h4 class="title">تسجيل كامعلم</h4>
                <p>ابدأ بإنشاء ملفك كمدرّس. سيتم حفظ تقدمك كلما تكمل قسماً. يمكنك العودة في أي وقت لإكمال التسجيل.</p>
              </div>


          
                <div class="row">



    @if(count($experiences) > 0)
    @foreach($experiences as $index => $experience)       
        <div class="col-md-6 col-12">
            <div class="form-group mb-4">
                <label for="type-{{ $index }}">نوع الخبرة</label>
                <input id="type-{{ $index }}" 
                       wire:model="experiences.{{ $index }}.type" 
                       type="text" 
                       placeholder="نوع الخبرة" 
                       name="type[{{ $index }}]" 
                       required />
            </div>
            @error("experiences.$index.type")
              <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-md-6 col-12">
            <div class="form-group mb-4">
                <label for="name-{{ $index }}">الجهة التعليميه التابع لها</label>
                <input id="name-{{ $index }}" 
                       wire:model="experiences.{{ $index }}.name" 
                       type="text" 
                       placeholder="الجهة التعليميه التابع لها" 
                       name="name[{{ $index }}]" 
                       required />
            </div>
            @error("experiences.$index.name")
              <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-md-12 col-12">
            <div class="form-group mb-4">
                <label for="desc-{{ $index }}">الوصف</label>
                <textarea id="desc-{{ $index }}" 
                          class="form-control textarea-control"  
                          wire:model="experiences.{{ $index }}.description"   
                          rows="4" cols="50" 
                          placeholder="اضف وصفآ موجزآ و خبرتك العملية و نقاط قوتك الرئيسية كمحترف"></textarea>
            </div>
            @error("experiences.$index.description")
              <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-md-6 col-12">
            <div class="form-group mb-4">
                <label for="start-{{ $index }}">سنة البدء</label>
                <input id="start-{{ $index }}" 
                       type="date" 
                       wire:model="experiences.{{ $index }}.start_date"  
                       name="start_date[{{ $index }}]" 
                       required />
            </div>

            @error("experiences.$index.start_date")
              <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="col-md-6 col-12">
            <div class="form-group mb-4">
                <label for="end-{{ $index }}">نهاية الدراسه</label>
                <input id="end-{{ $index }}" 
                       type="date" 
                       wire:model="experiences.{{ $index }}.end_date"  
                       name="end_date[{{ $index }}]" 
                       required />
            </div>

            @error("experiences.$index.end_date")
              <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

      <div class="cert-upload-wrapper">
    <div class="innerr">
        <img src="assets/images/resume.png" alt="">
        <p>أضف بيانات الاعتماد الخاصة بك عن طريق إضافة تعليم الخبرة والسيرة الذاتية</p>
        
        <div class="upload-btn-wrapper">
            <label for="upload-{{ $index }}" class="rts-btn d-inline-block w-100 btn-border">
                رفع شهادة
            </label>
            <input 
                type="file" 
                id="upload-{{ $index }}" 
                wire:model="experiences.{{ $index }}.file" 
                accept="image/*"
                class="hidden"
            />

            @error("experiences.$index.file")
              <span class="text-danger">{{ $message }}</span>
            @enderror
                                <!-- Upload Progress -->
                      <div wire:loading wire:target="experiences.{{ $index }}.file" class="mt-2">
                        <div class="progress">
                          <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%" id="uploadProgress">
                            0%
                          </div>
                        </div>
                      </div>

                      {{-- @error("experiences.{{ $index }}.file")
                      <div class="text-danger mt-1">{{ $message }}</div>
                      @enderror --}}
                    

                  <script>
                    document.addEventListener('livewire-upload-progress', event => {
                      let progress = event.detail.progress;
                      let bar = document.getElementById('uploadProgress');
                      if (bar) {
                        bar.style.width = progress + '%';
                        bar.innerText = progress + '%';
                      }
                    });

                  </script>


            {{-- ✅ Preview Image --}}
@if(isset($experiences[$index]['file']) && $experiences[$index]['file'] instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
    <img src="{{ $experiences[$index]['file']->temporaryUrl() }}" alt="preview" width="100" height="100">
@elseif(!empty($experiences[$index]['file']) && is_string($experiences[$index]['file']))
    <img src="{{ asset('uploads/' . $experiences[$index]['file']) }}" alt="saved" width="100" height="100">
@endif

        </div>
    </div>
</div>


        <hr class="mb-4 mt-4">
    @endforeach
    @endif






                  <button type="button" class="one-more-certificate"  wire:click.prevent="addExperience">
                    <a href=""><i class="fal fa-plus"></i> اضافة شهادة اخري</a>
                  </button>




                  <div class="col-md-12 col-xs-12 mt--20 text-center">
                    <div class="btns-flx">

                      {{-- <button name="submit" type="submit" id="submit" class="rts-btn d-inline-block w-100 next"> حفظ البيانات</button> --}}
                      
                      
                        <button type="button" wire:click="savestep6" class="rts-btn d-inline-block w-100 next" wire:loading.attr="disabled">
                        <span wire:loading.remove>حفظ البيانات</span>
                        <span wire:loading>
                          <i class="fa fa-spinner fa-spin"></i> جاري الحفظ...
                        </span>
                      </button>
                      
                      <button name="submit" wire:click="prevStep(5)" type="button" id="submit" class="rts-btn btn-border d-inline-block w-100 prev"> السابق</button>

                    </div>
                  </div>
                </div>





              </div>
          </div>
        </div>





{{-- =============================step7================================== --}}
        <!-- Content Step  -->
        <div class="col-12 step {{$steps[7]}}" >
          <div class="">
            <div class="login-page-form-area step-form-area">
              <div class="head-sign">
                <h4 class="title">معلومات الدفع</h4>
                <p>نستخدم هذه المعلومات لتحويل أرباحك بأمان وفي الوقت المحدد. جميع البيانات مشفرة ولا يتم مشاركتها مع أي طرف ثالث.</p>
              </div>

              <form action="#">
                <div class="row">
                  <div class="col-md-6 col-12">
                    <div class="form-group mb-4">
                      <label for="fullname">اسم صاحب الحساب</label>
                      <input id="fullname" type="text" placeholder="اسم صاحب الحساب"
                       name="name" wire:model="bank_owner" />
                    </div>
                    @error('bank_owner') 
                    <span class="text-danger">{{ $message }}</span>
                     @enderror
                  </div>

                  <div class="col-md-6 col-12">
                    <div class="form-group mb-4">
                      <label for="lname">رقم البطاقة البنكية</label>
                      <input id="lname" type="text" wire:model="card_bank_number" placeholder="رقم البطاقة البنكية" name="number" required />
                    </div>
                    @error('card_bank_number') 
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                  </div>




                  <div class="col-md-6 col-12">
                    <div class="form-group mb-4">
                      <label for="country">اسم البنك</label>
                            <input id="lname" type="text" wire:model="bank_name" placeholder="رقم البطاقة البنكية" name="number" required />
                    </div>
                    @error('bank_name') 
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                  </div>


                  <div class="col-md-12 col-xs-12 mt--20 text-center">
                    <div class="btns-flx">

                      <button type="button" wire:click="savestep7" class="rts-btn d-inline-block w-100 next" wire:loading.attr="disabled">
                        <span wire:loading.remove>حفظ البيانات</span>
                        <span wire:loading>
                          <i class="fa fa-spinner fa-spin"></i> جاري الحفظ...
                        </span>
                      </button>
                      
                      <button name="submit" wire:click="prevStep(6)" type="button" id="submit" class="rts-btn btn-border d-inline-block w-100 prev"> السابق</button>

                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>

        {{-- ==============================8========================== --}}

<div class="col-12 step {{$steps[8]}}" >
<div class="finish-page">
	
			<img class="faaro-1" src="assets/images/Group22.png" alt="">
					<img class="faaro-2" src="assets/images/Group20.png" alt="">
							<img class="faaro-3" src="assets/images/Group15.png" alt="">
									<img class="faaro-4" src="assets/images/Group21.png" alt="">
	
		<div class="finish-center">
		<img src="assets/images/finish.gif" alt="">
		<h2>شكرًا لك!</h2>
		<h4>شكرًا لك! تم إرسال ملفك الشخصي للمراجعة. سنُخطرك عبر البريد الإلكتروني خلال يومين إلى ثلاثة أيام عمل بعد الموافقة على ملفك الشخصي.</h4>
		
		                                            {{-- <button name="submit" wire:click="savestep8" type="button" id="submit" class="rts-btn w-100">إرسال الملف الشخصي النهائي</button> --}}

		           <button type="button" wire:click="savestep8" class="rts-btn d-inline-block w-100 next" wire:loading.attr="disabled">
                        <span wire:loading.remove>
                             إرسال الملف الشخصي النهائي
                        </span>
                        <span wire:loading>
                          <i class="fa fa-spinner fa-spin"></i> جاري الارسال...
                        </span>
                      </button>
                      
		</div>
	</div>

        </div>

{{-- ======================================================= --}}


      </div>
    </div>
  </div>





  <style>
    .step {
      display: none;
    }

    .step.active {
      display: block;
    }

    /* ظبط الـ height زي Bootstrap form-control */
    .select2-container .select2-selection--single {
      height: 50px !important;
      /* نفس ارتفاع bootstrap input */
      border: 1px solid #ced4da;
      border-radius: 0.375rem;
      /* نفس الradius */
      padding: 6px 12px;
      border: 1px;
    }

    /* ظبط مكان النص جوه */
    .select2-container .select2-selection__rendered {
      line-height: 38px !important;
    }

    /* ظبط السهم */
    .select2-container .select2-selection__arrow {
      height: 36px !important;
      right: 10px;
    }



    .step {
      display: none;
    }

    .step.active {
      display: block !important;
    }

  </style>








  @push('scripts')



  <script>
    document.addEventListener('livewire:navigated', () => {

      Livewire.on('start_timer', (event) => {
        //console.log(event);
        let time = event.time;
        let count = event.count;

        startTimer(time, count);

      });
    });

    function startTimer(remain, count) {

      // let remain = @json($time_remaining);
      // const count = @json($count);
      const timerEl = document.getElementById("timer");
      let interval;

      $('#timer_div').show();
      if (window.otpTimerInterval) {
        clearInterval(window.otpTimerInterval);
      }

      //alert(count +"mm"+remain);
      if (count > 0 && remain > 0) {
        interval = setInterval(() => {
          remain--;
          timerEl.innerText = remain;
          if (remain === 0) {
            $('#timer_div').hide();
            clearInterval(interval);
            callResetTimer();
          }
        }, 1000);


        window.otpTimerInterval = interval;
      } else {
        $('#timer_div').hide();
        if (interval) clearInterval(interval);
        callResetTimer();
      }
    }

    function callResetTimer() {
      @this.call('resetTimer');
    }

  </script>



  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const inputs = document.querySelectorAll(".otp-input-field");
      inputs[0].focus();
      inputs.forEach((input, index) => {
        input.addEventListener("input", (e) => {
          let val = e.target.value.replace(/\D/g, "");
          if (!val) {
            e.target.value = "";
            return;
          }

          e.target.value = val.slice(-1);

          if (index < inputs.length - 1 && e.target.value) {
            inputs[index + 1].focus();
          }

          let otp = Array.from(inputs).map(i => i.value).join("");

          @this.set("otp", otp);
        });

        input.addEventListener("keydown", (e) => {
          if (e.key === "Backspace" && !input.value && index > 0) {
            inputs[index - 1].focus();
          }
        });
      });
    });

  </script>





  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const input = document.querySelector("#phone");
      const iti = window.intlTelInput(input, {
        initialCountry: "auto"
        , geoIpLookup: function(success, failure) {
          fetch("https://ipapi.co/json")
            .then((res) => res.json())
            .then((data) => success(data.country_code))
            .catch(() => success("ksa"));
        }
        , utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
      , });

      // اربط مع Livewire عشان يرسل الرقم كامل مع كود الدولة
      input.addEventListener("blur", function() {
        @this.set("phone", iti.getNumber());
      });
    });

  </script>




  {{-- <script>
    document.addEventListener("livewire:navigated", initSelects);
    document.addEventListener("livewire:load", initSelects);
  document.addEventListener('DOMContentLoaded', function () {
        initSelect2();
    });

    // Re-initialize after Livewire updates
    document.addEventListener('livewire:updated', function () {
        initSelect2();
    });
     Livewire.hook('message.processed', (message, component) => {
            initSelect2();
        });


    function initSelects() {
        $('#countrySelect').select2();
        $('#nationalitySelect').select2();
      

        // عند تغيير الدولة
        $('#countrySelect').on('change', function (e) {          
            let val = $(this).val() ;
            @this.set('country_id', val);
            $('#nationalitySelect').val(val).trigger('change.select2');
            @this.set('nationality_id', val);
        });

        // عند تغيير الجنسية
        $('#nationalitySelect').on('change', function (e) {
            let val = $(this).val();
            @this.set('nationality_id', val);
            $('#countrySelect').val(val).trigger('change.select2');
            @this.set('country_id', val);
        });
        
      
        
        
      let inputs = @json($inputs);

for (let i = 0; i < inputs.length; i++) {
    // Initialize Curriculum Select2
    $('#curriculum-select' + i).select2({
        theme: 'bootstrap',
        placeholder: 'اختر المنهج الدراسى',
        allowClear: true,
        maximumSelectionLength: 5
    }).on('change', function (e) {
        var data = $(this).val();
        @this.set('inputs.' + i + '.curriculum_id', data);
    });

    // Initialize Subject Select2
    $('#subject-select' + i).select2({
        theme: 'bootstrap',
        placeholder: 'اختر المادة التى تدرسها',
        allowClear: true,
        maximumSelectionLength: 5
    }).on('change', function (e) {
        var data = $(this).val();
        @this.set('inputs.' + i + '.subject_id', data);
    });

    // Initialize Language Select2
    $('#lang-select' + i).select2({
        theme: 'bootstrap',
        placeholder: 'اختر اللغة',
        allowClear: true,
        maximumSelectionLength: 5
    }).on('change', function (e) {
        var data = $(this).val();
        @this.set('inputs.' + i + '.lang_id', data); // Ensure data is passed correctly
    });

    // Initialize Stage Select2
    $('#stage-select' + i).select2({
        theme: 'bootstrap',
        placeholder: 'اختر الصف الدراسى',
        allowClear: true,
        maximumSelectionLength: 5
    }).on('change', function (e) {
        var data = $(this).val();
        @this.set('inputs.' + i + '.stage_id', data);
    });

    // Pre-select values
    var curriculums = @json($user_curriculums ?? []);
    var subjects = @json($user_subjects ?? []);
    var langs = @json($user_langs ?? []);
    var stages = @json($user_stages ?? []);

    $('#curriculum-select' + i).val(curriculums).trigger('change');
    $('#subject-select' + i).val(subjects).trigger('change');
    $('#lang-select' + i).val(langs).trigger('change');
    $('#stage-select' + i).val(stages).trigger('change');
}
            // Curriculum Select2
            
            // Set selected values from Livewire
          





            // $('#subjectSelect').on('change', function (e) {
            //     var data = $(this).val();
            //     @this.set('user_subjects', data);
            // });

            // $('#stagesSelect').on('change', function (e) {
            //     var data = $(this).val();
            //     @this.set('user_stages', data);
            // });

            // $('#langSelect').on('change', function (e) {
            //     var data = $(this).val();
            //     @this.set('user_langs', data);
            // })


    }

    




</script> --}}


  @endpush
</div>
