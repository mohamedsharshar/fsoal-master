<div class="page-register">




  @if (app()->getLocale() == 'en')
    <style>
      /* 🔵 الاتجاه الإنجليزي (LTR) */
      body,
      html,
      {
      direction: ltr;
      text-align: left;
      }

      .page-register,
      form,
      .form-group {
        direction: ltr;
        text-align: left;
      }

      label {
        display: block;
        text-align: left;
        margin-left: 5px;
      }

      input,
      select,
      textarea {
        text-align: left;
        direction: ltr;
      }

      button,
      [type="submit"] {
        float: left;
      }

      .form-control {
        text-align: left;
      }



      .head-sign {
        direction: ltr;
        text-align: left;
        padding: 10px;
      }

      /* إجبار العنوان والفقرة على الترتيب العمودي */
      .login-page-form-area .head-sign {
        display: block;
        width: 100%;
        direction: ltr;
        /* أو rtl للعربية */
        text-align: left;
        /* أو right للعربية */
      }

      /* اجعل العنوان في سطر مستقل */
      .login-page-form-area .head-sign .title {
        display: block !important;
        /* يجبره يكون في سطر لوحده */
        float: none !important;
        /* يمنع الطفو */
        font-weight: bold;
        font-size: 22px;
        margin: 0 0 8px 0;
        /* مسافة بين العنوان والفقرة */
        line-height: 1.4;
      }

      /* اجعل الفقرة أسفل العنوان */
      .login-page-form-area .head-sign p {
        display: block !important;
        float: none !important;
        color: #555;
        margin: 0;
        text-align: left;
        line-height: 1.6;
      }

      .head-sign h4 {
        text-align: left !important;
        direction: ltr !important;
      }
    </style>
  @endif

  <div class="ray-steps">
    <div class="container">
      <ul>
        <li class="oncestep st-{{ $steps_status[1] }}">
          <div class="ico"><span>1</span><i class="fal fa-check"></i></div>
          <div class="text">{{ __('auth.register_email') }}</div>
          <div class="line"><span></span></div>
        </li>

        <li class="once-step st-{{ $steps_status[2] }}">
          <div class="ico"><span>2</span><i class="fal fa-check"></i></div>
          <div class="text">{{ __('auth.verification_code') }}</div>
          <div class="line"><span></span></div>
        </li>

        <li class="once-step st-{{ $steps_status[3] }}">
          <div class="ico"><span>3</span><i class="fal fa-check"></i></div>
          <div class="text">{{ __('auth.personal_info') }}</div>
          <div class="line"><span></span></div>
        </li>

        <li class="once-step st-{{ $steps_status[4] }}">
          <div class="ico"><span>4</span><i class="fal fa-check"></i></div>
          <div class="text">{{ __('auth.topics') }}</div>
          <div class="line"><span></span></div>
        </li>

        <li class="once-step st-{{ $steps_status[5] }}">
          <div class="ico"><span>5</span><i class="fal fa-check"></i></div>
          <div class="text">{{ __('auth.profile_media') }}</div>
          <div class="line"><span></span></div>
        </li>

        <li class="once-step st-{{ $steps_status[6] }}">
          <div class="ico"><span>6</span><i class="fal fa-check"></i></div>
          <div class="text">
            {{-- {{ __('auth.cv') }} --}}
            {{ __('auth.qualifications_education') }}
          </div>
          <div class="line"><span></span></div>
        </li>

        <li class="once-step st-{{ $steps_status[7] }}">
          <div class="ico"><span>7</span><i class="fal fa-check"></i></div>
          <div class="text">
            {{-- {{ __('auth.confirmation') }} --}}
            @lang('auth.payment.title')
          </div>
          <div class="line"><span></span></div>
        </li>
      </ul>
    </div>
  </div>
  <style>
    .text {
      white-space: nowrap;
    }
  </style>


  <div class="bg-gray section-padding login-registration-wrapper loder-form full-form bg-gray">
    <div class="container">
      <div class="row justify-content-center">


        {{-- ==============================step1===================================== --}}
        @if ($steps[1] == 'active')
          <div class="col-12 step {{$steps[1]}} ">
            <div class="">
              <div class="login-page-form-area step-form-area">
                <div class="head-sign">
                  <h4 class="title">
                    {{ __('auth.register_as_teacher') }}
                  </h4>

                  <p>
                    {{ __('auth.register_as_teacher_desc') }}
                  </p>

                </div>

                <form wire:submit.prevent="saveEmail">
                  <div class="row">

                    <div class="col-md-12 col-12">
                      <div class="form-group mb-4">
                        <label for="email">{{ __('auth.email_label') }}</label>
                        <input id="email" type="text" placeholder="{{ __('auth.email_placeholder') }}" name="email"
                          wire:model.live="email" class="form-control @error('email') is-invalid @enderror" />

                        @error('email')
                          <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                      </div>
                    </div>

                    <div class="col-md-12 col-12">
                      <div class="single-input-wrapper">
                        <label for="password">{{ __('auth.password_lable') }}</label>
                        <input id="password" class="pass-input text-dark" type="password" wire:model="password">
                        <span class="toggle-password fal fa-eye"></span>
                      </div>
                      @error('password')
                        <div class="text-danger">{{ $message }}</div>
                      @enderror
                    </div>
                    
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

                    <div class="col-md-12 col-xs-12 mt--20 text-center">
                      <div class="btns-flx">
                        <button type="submit" class="rts-btn d-inline-block w-100 next">
                          <span wire:loading.remove wire:target="saveEmail">
                            {{ __('auth.send_verification_link') }}
                          </span>

                          <span wire:loading wire:target="saveEmail">
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            {{ __('auth.loading') }}
                          </span>
                        </button>
                      </div>
                    </div>
                  </div>
                </form>

              </div>
            </div>
          </div>
        @endif

        {{-- ================================step 2=================================================== --}}
        @if($steps[2] == 'active')
          <div class="col-12 step {{$steps[2]}} ">
            <div class="">
              <div class="login-page-form-area step-form-area">
                <div class="otp-title">
                  <img src="{{asset('auth/assets/images/ver.gif')}}" alt="top">
                  <h2>{{ __('auth.verify_email') }}</h2>
                  <p>{{ __('auth.verify_email_desc') }}</p>

                  <form>
                    <div class="d-flex otp-input docode" style="direction: ltr">
                      <input type="text" maxlength="1" inputmode="numeric"
                        class="form-control otp-input-field text-center" />
                      <input type="text" maxlength="1" inputmode="numeric"
                        class="form-control otp-input-field text-center" />
                      <input type="text" maxlength="1" inputmode="numeric"
                        class="form-control otp-input-field text-center" />
                      <input type="text" maxlength="1" inputmode="numeric"
                        class="form-control otp-input-field text-center" />
                      <input type="text" maxlength="1" inputmode="numeric"
                        class="form-control otp-input-field text-center" />
                      <input type="text" maxlength="1" inputmode="numeric"
                        class="form-control otp-input-field text-center" />
                    </div>

                    <div class="resend-text">
                      <div class="mt-4 d-flex flex-column align-items-center " wire:ignore.self>
                        <div class="fs-4 text-success mb-3 mt-3" id="timer_div">
                          <span id="timer"></span>
                        </div>

                        @if ($count > 0)
                          @if ($time_remaining <= 0)
                            <button id="resendOtpBtn" wire:click.prevent="ResendOtp" wire:loading.attr="disabled"
                              class="btn btn-outline-success d-flex align-items-center justify-content-center px-4 py-2">
                              <span>{{ __('auth.resend') }}</span>
                              <div wire:loading wire:target="ResendOtp"
                                class="spinner-border spinner-border-sm text-success ms-2" role="status">
                                <span class="visually-hidden">{{ __('auth.sending') }}</span>
                              </div>
                            </button>
                          @endif
                        @else
                          <p class="text-danger mt-3">{{ __('auth.too_many_attempts') }}</p>
                        @endif

                        <div class="d-flex justify-content-center mt-3 text-danger">
                          @error('otp') {{ $message }} @enderror
                        </div>
                      </div>
                    </div>

                    <button type="button" wire:click="verifyOtp" wire:loading.attr="disabled" {{ $otpBtn }}
                      class="rts-btn d-block w-100 next">
                      <span wire:loading wire:target="verifyOtp" class="spinner-border spinner-border-sm me-2"
                        role="status" aria-hidden="true"></span>
                      {{ __('auth.confirm') }}
                    </button>
                  </form>

                  @if ($count >= 0)
                    <div class="mt-3 col-12 text-center">
                      <span>{{ __('auth.remaining_attempts') }} </span>
                      <span class="{{ $count > 0 ? 'text-success fw-bold' : 'text-danger fw-bold' }}">{{ $count }}</span>
                    </div>
                  @endif

                </div>
              </div>
            </div>
          </div>
        @endif


        {{-- =================================step3================================== --}}


        @if($steps[3] == 'active')
          <div class="col-12 step {{$steps[3]}}">
            <div class="">
              <div class="login-page-form-area step-form-area">
                <div class="head-sign">
                  <h4 class="title">{{ __('auth.register_as_teacher') }}</h4>
                  <p>{{ __('auth.start_teacher_profile') }}</p>
                </div>

                <form wire:submit.prevent="savePersonalInfo">
                  <div class="row">
                    <div class="col-md-6 col-12">
                      <div class="form-group mb-4">
                        <label for="fname">{{ __('ms_lang.first_name') }}</label>
                        <input id="fname" type="text" placeholder="" wire:model.live="name"
                          class="form-control @error('name') is_invalid @enderror" />
                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                      </div>
                    </div>

                    <div class="col-md-6 col-12">
                      <div class="form-group mb-4">
                        <label for="lname">{{ __('auth.last_name') }}</label>
                        <input id="lname" type="text" placeholder="" wire:model.live="lname"
                          class="form-control @error('lname') is_invalid @enderror" />
                        @error('lname') <span class="text-danger">{{ $message }}</span> @enderror
                      </div>
                    </div>

                    <div class="col-md-6 col-12">
                      <div class="form-group mb-4" wire:ignore>
                        <label for="phone">{{ __('auth.phone_number') }}</label>
                        <input id="phone" type="tel" placeholder="" wire:model.live="phone"
                          class="form-control @error('phone') is_invalid @enderror" />
                      </div>
                      @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="col-md-6 col-12">
                      <div class="form-group mb-4">
                        <label for="email">{{ __('auth.email_label') }}</label>
                        <input id="email" type="email" disabled placeholder="" wire:model.live="email"
                          class="form-control @error('email') is_invalid @enderror" />
                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                      </div>
                    </div>


                    <div class="col-md-6 col-12">
                      <div class="form-group mb-4" wire:ignore>
                        <label>{{ __('auth.country') }}</label>
                        <select id="countrySelect" wire:model="country_id" class="form-control" style="width: 100%;">
                          <option value="">{{ __('auth.choose') }}</option>
                          @foreach($countries as $country)
                            <option value="{{ $country->id }}" @if($country_id == $country->id) selected @endif>
                              {{ app()->getLocale() == 'ar' ? $country->name : $country->name_en }}
                            </option>
                          @endforeach
                        </select>
                        @error('country_id') <span class="text-danger">{{ $message }}</span> @enderror
                      </div>
                    </div>

                    <div class="col-md-6 col-12">
                      <div class="form-group mb-4" wire:ignore>
                        <label>{{ __('auth.nationality') }}</label>
                        <select id="nationalitySelect" wire:model="nationality_id" class="form-control"
                          style="width: 100%;">
                          <option value="">{{ __('auth.choose') }}</option>
                          @foreach($countries as $country)
                            <option value="{{ $country->id }}" @if($nationality_id == $country->id) selected @endif>
                              {{ app()->getLocale() == 'ar' ? $country->nationality : $country->nationality_en }}
                            </option>
                          @endforeach
                        </select>
                        @error('nationality_id') <span class="text-danger">{{ $message }}</span> @enderror
                      </div>
                    </div>


                    <div class="col-md-6 col-12">
                      <div class="form-group mb-4">
                        <label>{{ __('auth.gender') }}</label>
                        <select wire:model.live="gender" class="form-control @error('gender') is_invalid @enderror">
                          <option value="">{{ __('auth.choose') }}</option>
                          <option value="male">{{ __('auth.male') }}</option>
                          <option value="female">{{ __('auth.female') }}</option>
                        </select>
                        @error('gender') <span class="text-danger">{{ $message }}</span> @enderror
                      </div>
                    </div>

                    <div class="col-md-6 col-12" hidden>
                      <div class="form-group mb-4">
                        <label>{{ __('auth.role') }}</label>
                        <select wire:model.live="role_id" class="form-control @error('role_id') is_invalid @enderror">
                          <option value="">{{ __('auth.choose') }}</option>
                          <option value="3" class="selected">{{ __('auth.teacher') }}</option>
                        </select>
                        @error('role_id') <span class="text-danger">{{ $message }}</span> @enderror
                      </div>
                    </div>



                    <div class="col-lg-12">
                      <div class="form-group mb-4">
                        <label for="identity_file">{{ __('auth.identity_file') }}</label>
                        <div class="custom-file d-flex align-items-center border rounded p-2 position-relative">
                          <input type="file" accept="image/*" id="identity_file" wire:model="identity_file" class="d-none"
                            onchange="document.getElementById('file-upload-filename').innerText =
                                  this.files[0]?.name ?? ''">
                          <div class="flex-grow-1">
                            <span id="file-upload-filename" class="text-muted">{{ __('auth.no_file_chosen') }}</span>
                          </div>
                          <button type="button" class="btn btn-outline-primary"
                            onclick="document.getElementById('identity_file').click()">
                            <i class="fal fa-upload"></i>
                          </button>
                        </div>

                        {{-- ====================== --}}
                        <!-- Preview -->
                        @if ($identity_file_old)
                          <div class="mt-3 position-relative d-inline-block">
                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 start-0"
                              style="border-radius: 50%;" wire:click="$set('identity_file_old', null)">
                              ✕
                            </button>
                            <img src="{{ asset('uploads/' . $identity_file_old) }}" width="120" height="120"
                              class="border rounded" />

                          </div>
                        @elseif($identity_file)
                          <div class="mt-3 position-relative d-inline-block">
                            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 start-0"
                              style="border-radius: 50%;" wire:click="$set('identity_file', null)">
                              ✕
                            </button>
                            <img src="{{ $identity_file->temporaryUrl() }}" width="120" height="120"
                              class="border rounded" />
                          </div>
                        @else

                          @error('identity_file')
                            <div class="text-danger mt-1">{{ $message }}</div>
                          @enderror

                        @endif

                        <!-- Upload Progress -->
                        <div wire:loading wire:target="identity_file" class="mt-2">
                          <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                              style="width: 0%" id="uploadProgress">
                              0%
                            </div>
                          </div>
                        </div>

                        {{-- @error('identity_file')
                        <div class="text-danger mt-1">{{ $message }}
                        </div>
                        @enderror --}}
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

                      {{-- ================= --}}
                    </div>

                    <div class="col-md-12 col-xs-12 mt--20 text-center">
                      <div class="btns-flx">
                        <button type="submit" class="rts-btn d-inline-block w-100 next" wire:loading.attr="disabled">
                          <span wire:loading.remove>{{ __('auth.save_data') }}</span>
                          <span wire:loading>
                            <i class="fa fa-spinner fa-spin"></i> {{ __('auth.saving') }}
                          </span>
                        </button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        @endif



        {{-- =====================================step4============================================== --}}


        @if($steps[4])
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
                            <a wire:click="removeInput({{ $index }},{{$input['id'] ?? '0' }})"
                              class="btn btn-danger text-white" style="float:left">
                              {{ __('auth.delete') }}
                            </a>
                          </div>

                          <div class="col-md-6 form-group">
                            <div class="p-0 m-0" wire:ignore>
                              <label>{{ __('auth.select_stage') }}</label>
                              <select wire:model="inputs.{{ $index }}.stage_id" class="form-control p-0"
                                id="stage-select{{ $index }}">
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
                              <select wire:model="inputs.{{ $index }}.curriculum_id"
                                class="form-control p-0 select2-curriculum" id="curriculum-select{{ $index }}">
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
                              <select wire:model="inputs.{{ $index }}.subject_id" class="form-control p-0 select2-subject"
                                id="subject-select{{ $index }}">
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
                              <select wire:model="inputs.{{ $index }}.lang_id" class="form-control p-0 select2-lang"
                                id="lang-select{{ $index }}">
                                <option value="">{{ __('auth.choose') }}</option>
                                @foreach($countries as $lang)
                                  <option value="{{ $lang->id }}">{{ $lang->lang . '-' . $lang->name }}</option>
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
                        <button type="button" wire:click="savestep4" class="rts-btn d-inline-block w-100 next"
                          wire:loading.attr="disabled">
                          <span wire:loading.remove>{{ __('auth.save_data') }}</span>
                          <span wire:loading>
                            <i class="fa fa-spinner fa-spin"></i> {{ __('auth.saving') }}
                          </span>
                        </button>

                        <button type="button" wire:click.prevent="prevStep(3)"
                          class="rts-btn btn-border d-inline-block w-100 prev">
                          {{ __('auth.previous') }}
                        </button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        @endif


        {{-- =================================step5============================================== --}}

        <!-- Content Step  -->

        @if ($steps[5] == 'active')
          <div class="col-12 step  {{$steps[5]}}">
            <div class="">
              <div class="login-page-form-area step-form-area">
                <div class="head-sign">
                  <h4 class="title">{{ __('auth.Profile Picture') }}</h4>
                  <p>
                    {{ __('auth.Enhance your professional profile with a recent profile picture, an introduction video, and a short bio.') }}
                  </p>
                </div>

                <form>
                  <div class="row">
                    <div class="col-md-12 col-12">
                      <div class="form-group mb-4">
                        <div class="avtar-pio">
                          <div class="avr-img">

                            @if ($img)
                              <img id="profileImage" src="{{ $img->temporaryUrl() }}" alt="Profile Image">
                            @elseif ($img_old)
                              <img id="profileImage" src="{{ asset(img_chk_exist($img_old)) }}" alt="Profile Image">
                            @else
                              <img id="profileImage" src="{{ asset('uploads/avatar.png') }}" alt="Default Avatar">
                            @endif


                          </div>

                          <div class="avr-text">
                            <h2> {{$user->name . ' ' . $user->lname}}
                              <img src="{{ asset("auth/assets/images/$country_id-flag.png") }}" alt="">
                            </h2>

                            @php
                              $subjects = [];
                              $langs = [];
                              $curriculums = [];
                              $stages = [];

                              $data = App\Models\UserCurriculumSubject::with(['subject', 'lang', 'curriculum', 'stage'])
                                ->where('user_id', $user?->id)
                                ->get();

                              if ($data->count() > 0) {
                                foreach ($data as $d) {
                                  if ($d->subject)
                                    $subjects[] = $d->subject;
                                  if ($d->lang)
                                    $langs[] = $d->lang;
                                  if ($d->curriculum)
                                    $curriculums[] = $d->curriculum;
                                  if ($d->stage)
                                    $stages[] = $d->stage;
                                }
                              }
                            @endphp

                            <p>
                              @php
                                if (count($subjects) > 1) {
                                  echo __('ms_lang.teaches') . ' ';
                                  foreach ($subjects as $subject) {
                                    echo $subject->name . ', ';
                                  }
                                } else {
                                  echo __('ms_lang.teaches') . ' ';
                                  foreach ($subjects as $subject) {
                                    echo $subject->name;
                                  }
                                }
                              @endphp
                              <br>
                              @php
                                if (count($langs) > 1) {
                                  echo __('ms_lang.speaks') . ' ';
                                  foreach ($langs as $lang) {
                                    echo $lang->name . '-' . $lang->lang . ', ';
                                  }
                                } else {
                                  echo __('ms_lang.teaches') . ' ';
                                  foreach ($langs as $lang) {
                                    echo $lang->name;
                                  }
                                }
                              @endphp
                              <br>
                              @php
                                if (count($stages) > 1) {
                                  echo __('ms_lang.teaches') . ' ';
                                  foreach ($stages as $stage) {
                                    echo $stage->name . ', ';
                                  }
                                } else {
                                  echo __('ms_lang.teaches') . ' ';
                                  foreach ($stages as $stage) {
                                    echo $stage->name;
                                  }
                                }
                              @endphp
                            </p>

                            <div class="upload-btn-wrapper">
                              <label for="upload"
                                class="rts-btn d-inline-block w-100 btn-border">{{ __('auth.Upload Picture') }}</label>
                              <input type="file" wire:model.live="img" name="myfile" id="upload" accept="image/*" />
                              @error('img')
                                <span class="text-danger">{{ $message }}</span>
                              @enderror
                            </div>
                          </div>
                        </div>

                        <div class="form-group mb-4">
                          <label for="jop">{{ __('auth.Different Sizes') }}</label>
                          <div class="extra-sizes">
                            @foreach([1, 2, 3] as $i)
                              @if ($img)
                                <img id="thumb{{ $i }}" src="{{ $img->temporaryUrl() }}" alt="thumb">
                              @elseif($img_old)
                                <img id="thumb{{ $i }}" src="{{ asset(img_chk_exist($img_old)) }}" alt="thumb">
                              @else
                                <img id="thumb{{ $i }}" src="{{ asset('uploads/avatar.png') }}" alt="Default Avatar">
                              @endif

                            @endforeach
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-lg-12">
                      <div class="form-group mb-4">
                        <label class="file">
                          <label for="jop">{{ __('auth.Introduction Video') }}</label>
                          <div>
                            <input type="text" wire:model.live="video_link" name="video" id="video-upload" required="" />
                            <div class="custom-file-filename">
                              @error('video_link')
                                <span class="text-danger">{{ $message }}</span>
                              @enderror
                            </div>
                          </div>
                        </label>
                      </div>
                    </div>

                    <div class="col-md-12 col-12">
                      <div class="form-group mb-4" wire:ignore>
                        <label for="country">{{ __('auth.Bio') }}</label>
                        <textarea name="bio" id="bio" wire:model.live="bio" id="w3review"
                          class="form-control textarea-control" name="w3review" rows="4" cols="50"
                          placeholder="{{ __('auth.Add a brief description, your work experience, and key strengths as a professional') }}"></textarea>

                      </div>
                      @error('bio')
                        <span class="text-danger">{{ $message }}</span>
                      @enderror
                    </div>

                    <div class="col-lg-12">
                      <div class="form-group mb-4">
                        <label>{{ __('auth.Your photo requirements') }}</label>
                        <div class="cond">
                          <div class="images">
                            @foreach([1, 2, 3] as $i)
                              <div class="image">
                                @if ($img)
                                  <img src="{{ $img->temporaryUrl() }}" alt="">
                                @elseif($img_old)
                                  <img src="{{ img_chk_exist($img_old) }}" alt="">
                                @else
                                  <img src="{{ asset('uploads/avatar.png') }}">
                                @endif
                              </div>
                            @endforeach
                          </div>
                          <ul>
                            <li>{{ __('auth.You must look forward') }}</li>
                            <li>{{ __('auth.The photo must show face and shoulders') }}</li>
                            <li>{{ __('auth.You must look centered and straight') }}</li>
                            <li>
                              {{ __('auth.Make sure your eyes and face are fully visible (except for religious necessities)') }}
                            </li>
                            <li>{{ __('auth.Avoid showing anyone else in the picture') }}</li>
                            <li>{{ __('auth.Use a high-resolution color photo without filters') }}</li>
                            <li>{{ __('auth.Avoid logos or contact information') }}</li>
                          </ul>
                        </div>
                      </div>
                    </div>

                    <div class="col-md-12 col-xs-12 mt--20 text-center">
                      <div class="btns-flx">
                        <button type="button" wire:click="savestep5" class="rts-btn d-inline-block w-100 next"
                          wire:loading.attr="disabled">
                          <span wire:loading.remove>{{ __('auth.Save Data') }}</span>
                          <span wire:loading>
                            <i class="fa fa-spinner fa-spin"></i> {{ __('auth.Saving...') }}
                          </span>
                        </button>

                        <button name="submit" wire:click="prevStep(4)" type="button" id="submit"
                          class="rts-btn btn-border d-inline-block w-100 prev">
                          {{ __('auth.Previous') }}
                        </button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        @endif

      </div>

      {{-- =============================== step6======================================================= --}}

      <!-- Content Step  -->
      @if ($steps[6] == 'active')
        <div class="col-12 step {{ $steps[6] }}">
          <div class="">
            <div class="login-page-form-area step-form-area">
              <div class="head-sign">
                <h4 class="title">
                  {{-- {{ __('auth.register_as_teacher') }} --}}
                  {{ __('auth.qualifications_education') }}
                </h4>
                <p>{{ __('auth.register_as_teacher_desc') }}</p>
              </div>

              <div class="row">

                @if(count($experiences) > 0)
                  @foreach($experiences as $index => $experience)
                    <div class="col-md-6 col-12">
                      <div class="form-group mb-4">
                        <label for="type-{{ $index }}">{{ __('auth.experience_type') }}</label>
                        <input id="type-{{ $index }}" wire:model="experiences.{{ $index }}.type" type="text"
                          placeholder="{{ __('auth.experience_type_placeholder') }}" name="type[{{ $index }}]" required />
                      </div>
                      @error("experiences.$index.type")
                        <span class="text-danger">{{ $message }}</span>
                      @enderror
                    </div>

                    <div class="col-md-6 col-12">
                      <div class="form-group mb-4">
                        <label for="name-{{ $index }}">{{ __('auth.organization_name') }}</label>
                        <input id="name-{{ $index }}" wire:model="experiences.{{ $index }}.name" type="text"
                          placeholder="{{ __('auth.organization_name_placeholder') }}" name="name[{{ $index }}]" required />
                      </div>
                      @error("experiences.$index.name")
                        <span class="text-danger">{{ $message }}</span>
                      @enderror
                    </div>

                    <div class="col-md-12 col-12">
                      <div class="form-group mb-4">
                        <label for="desc-{{ $index }}">{{ __('auth.description') }}</label>
                        <textarea id="desc-{{ $index }}" class="form-control textarea-control"
                          wire:model="experiences.{{ $index }}.description" rows="4" cols="50"
                          placeholder="{{ __('auth.description_placeholder') }}"></textarea>
                      </div>
                      @error("experiences.$index.description")
                        <span class="text-danger">{{ $message }}</span>
                      @enderror
                    </div>

                    <div class="col-md-6 col-12">
                      <div class="form-group mb-4">
                        <label for="start-{{ $index }}">{{ __('auth.start_year') }}</label>
                        <input id="start-{{ $index }}" type="date" wire:model="experiences.{{ $index }}.start_date"
                          name="start_date[{{ $index }}]" required />
                      </div>
                      @error("experiences.$index.start_date")
                        <span class="text-danger">{{ $message }}</span>
                      @enderror
                    </div>

                    <div class="col-md-6 col-12">
                      <div class="form-group mb-4">
                        <label for="end-{{ $index }}">{{ __('auth.end_year') }}</label>
                        <input id="end-{{ $index }}" type="date" wire:model="experiences.{{ $index }}.end_date"
                          name="end_date[{{ $index }}]" required />
                      </div>
                      @error("experiences.$index.end_date")
                        <span class="text-danger">{{ $message }}</span>
                      @enderror
                    </div>

                    <div class="cert-upload-wrapper">
                      <div class="innerr">
                        <img src="assets/images/resume.png" alt="">
                        <p>{{ __('auth.credentials_text') }}</p>

                        <div class="upload-btn-wrapper">
                          <label for="upload-{{ $index }}" class="rts-btn d-inline-block w-100 btn-border">
                            {{ __('auth.upload_certificate') }}
                          </label>
                          <input type="file" id="upload-{{ $index }}" wire:model="experiences.{{ $index }}.file"
                            accept=".pdf, .doc, .docx, image/*" class="hidden" onchange="openCropper(event, {{ $index }})" />

                          @error("experiences.$index.file")
                            <span class="text-danger">{{ $message }}</span>
                          @enderror

                          <!-- Upload Progress -->
                          <div wire:loading wire:target="experiences.{{ $index }}.file" class="mt-2">
                            <div class="progress">
                              <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                                style="width: 0%" id="uploadProgress">
                                0%
                              </div>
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

                          @php
                            $file = $experiences[$index]['file'] ?? null;
                          @endphp

                          @if($file instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
                            @php
                              $ext = strtolower($file->getClientOriginalExtension());
                            @endphp

                            @if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                              <img src="{{ $file->temporaryUrl() }}" alt="preview" width="100" height="100">
                            @else
                              <p class="text-muted">📎 {{ $file->getClientOriginalName() }}</p>
                            @endif

                          @elseif(!empty($file) && is_string($file) && \Illuminate\Support\Str::startsWith($file, 'data:image'))
                            <img src="{{ $file }}" alt="base64-preview" width="100" height="100">

                          @elseif(!empty($file) && is_string($file))
                            @php
                              $ext = pathinfo($file, PATHINFO_EXTENSION);
                            @endphp

                            @if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                              <img src="{{ asset('uploads/' . $file) }}" alt="saved" width="100" height="100">
                            @else
                              <p class="text-muted">📎 {{ basename($file) }}</p>
                            @endif
                          @endif
                        </div>
                      </div>
                    </div>

                    {{-- =============================================== --}}




                    {{-- ================================================ --}}
                    <hr class="mb-4 mt-4">
                  @endforeach
                @endif








                <button type="button" class="one-more-certificate" wire:click.prevent="addExperience">
                  <a href=""><i class="fal fa-plus"></i> {{ __('auth.add_certificate') }}</a>
                </button>

                <div class="col-md-12 col-xs-12 mt--20 text-center">
                  <div class="btns-flx">
                    <button type="button" wire:click="savestep6" class="rts-btn d-inline-block w-100 next"
                      wire:loading.attr="disabled">
                      <span wire:loading.remove>{{ __('auth.save_data') }}</span>
                      <span wire:loading>
                        <i class="fa fa-spinner fa-spin"></i> {{ __('auth.saving') }}
                      </span>
                    </button>

                    <button name="submit" wire:click="prevStep(5)" type="button" id="submit"
                      class="rts-btn btn-border d-inline-block w-100 prev">
                      {{ __('auth.previous') }}
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @endif

      {{-- =============================step7================================== --}}
      <!-- Content Step  -->
      @if ($steps[7] == 'active')
        <div class="col-12 step {{ $steps[7] }}">
          <div class="">
            <div class="login-page-form-area step-form-area">
              <div class="head-sign">
                <h4 class="title">@lang('auth.payment.title')</h4>
                <p>@lang('auth.payment.description')</p>
              </div>

              <form wire:submit.prevent="savestep7" autocomplete="off">
                <div class="row">
                  <!-- Account Holder Name -->
                  <div class="col-md-6 col-12">
                    <div class="form-group mb-4">
                      <label for="account_owner">@lang('auth.account_holder')</label>
                      <input id="account_owner" type="text" name="account_owner"
                        placeholder="@lang('auth.payment.account_holder')" wire:model.live="account_owner" />
                    </div>
                    @error('account_owner')
                      <span class="text-danger">{{ $message }}</span>
                    @enderror
                  </div>

                  <!-- Bank Card Number -->
                  <div class="col-md-6 col-12">
                    <div class="form-group mb-4">
                      <label for="account_bank_number">{{ __('auth.bank_account_number') }}</label>
                      <input id="account_bank_number" type="text" name="account_bank_number"
                        placeholder="@lang('auth.bank_account_number')" wire:model.live="account_bank_number" />
                    </div>
                    @error('account_bank_number')
                      <span class="text-danger">{{ $message }}</span>
                    @enderror
                  </div>

                  <!-- Bank Name -->
                  <div class="col-md-6 col-12">
                    <div class="form-group mb-4">
                      <label for="bank_name">@lang('auth.bank_name')</label>
                      <input id="bank_name" type="text" name="bank_name" placeholder="@lang('auth.payment.bank_name')"
                        wire:model="bank_name" />
                    </div>
                    @error('bank_name')
                      <span class="text-danger">{{ $message }}</span>
                    @enderror
                  </div>




                  {{-- @if($currency !== 'SAR') --}}
                  <div class="col-md-6">
                    <div class="form-group mb-3">
                      <label>{{ __('auth.swift_code') }} ({{ __('auth.optional') }})</label>
                      <input type="text" class="form-control" wire:model="swift_code">
                    </div>
                  </div>
                  {{-- @endif --}}




                  <div class="col-md-6">
                    <div class="form-group mb-3">
                      <label>{{ __('auth.currency') }}</label>
                      <select class="form-control" wire:model.live="currency">
                        <option value="">{{ __('auth.select_currency') }}</option>
                        <option value="SAR">SAR</option>
                        <option value="EGP">EGP</option>
                      </select>
                      @error('currency') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                  </div>




                  <!-- Buttons -->
                  <div class="col-md-12 col-xs-12 mt--20 text-center">
                    <div class="btns-flx">
                      <button type="submit" class="rts-btn d-inline-block w-100 next" wire:loading.attr="disabled">
                        <span wire:loading.remove>@lang('auth.payment.save')</span>
                        <span wire:loading>
                          <i class="fa fa-spinner fa-spin"></i> @lang('auth.payment.saving')
                        </span>
                      </button>

                      <button type="button" wire:click="prevStep(6)" class="rts-btn btn-border d-inline-block w-100 prev">
                        @lang('auth.payment.previous')
                      </button>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      @endif


      {{-- ==============================8========================== --}}

      @if ($steps[8])
        <div class="col-12 step {{ $steps[8] }}">
          <div class="finish-page">
            <img class="faaro-1" src="assets/images/Group22.png" alt="">
            <img class="faaro-2" src="assets/images/Group20.png" alt="">
            <img class="faaro-3" src="assets/images/Group15.png" alt="">
            <img class="faaro-4" src="assets/images/Group21.png" alt="">

            <div class="finish-center">
              <img src="assets/images/finish.gif" alt="">

              <h2>@lang('auth.finish.title')</h2>
              <h4>@lang('auth.finish.description')</h4>

              <button type="button" wire:click="savestep8" class="rts-btn d-inline-block w-100 next"
                wire:loading.attr="disabled">
                <span wire:loading.remove>
                  @lang('auth.finish.submit')
                </span>
                <span wire:loading>
                  <i class="fa fa-spinner fa-spin"></i> @lang('auth.finish.sending')
                </span>
              </button>
            </div>
          </div>
        </div>
      @endif

      {{-- ======================================================= --}}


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
      document.addEventListener("DOMContentLoaded", function () {
        const input = document.querySelector("#phone");
        const iti = window.intlTelInput(input, {
          initialCountry: "auto",
          geoIpLookup: function (success, failure) {
            fetch("https://ipapi.co/json")
              .then((res) => res.json())
              .then((data) => success(data.country_code))
              .catch(() => success("ksa"));
          },
          utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js",
        });

        // اربط مع Livewire عشان يرسل الرقم كامل مع كود الدولة
        input.addEventListener("blur", function () {
          @this.set("phone", iti.getNumber());
        });
      });
    </script>




    {{--
    <script>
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
          let val = $(this).val();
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







    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"
      integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous">
      </script>
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-lite.min.js"></script>
    <style>
      .note-btn .note-btn-custom input[type="color"] {
        width: 20px !important;
        /* عرض صغير */
        height: 20px !important;
        /* ارتفاع صغير */
        padding: 0 !important;
        margin: 0 !important;
        border: none !important;
        /* vertical-align: middle; */
        cursor: pointer;
        border-radius: 3px;

      }

      .note-editable {
        min-height: 100px !important;
        /* نفس ارتفاعك */
        padding-top: 8px !important;
        /* علشان يبدأ من فوق */
        vertical-align: top !important;
        /* يخلي النص في الأعلى */
        line-height: 1.4 !important;
        /* يخلي الكتابة طبيعية */
      }
    </style>

    <script>
      $(function () {
        // List of fields to initialize with Summernote
        const fields = ['bio'];

        fields.forEach(field => {
          $(`#${field}`).summernote({
            placeholder: `Enter ${field.replace('_', ' ')}`,
            tabsize: 2,
            height: 100,
            toolbar: [
              ['style', ['style']],
              ['font', ['bold', 'underline', 'clear']],
              ['fontsize', ['fontsize']],
              ['color', ['color']],
              ['custom', [`customColorPicker_${field}`]],
              ['para', ['ul', 'ol', 'paragraph']],
              ['table', ['table']],
              ['insert', ['link', 'picture', 'video']],
              ['view', ['fullscreen', 'codeview', 'help']]
            ],
            fontSizes: ['8', '10', '12', '14', '16', '18', '20', '24', '28', '32', '36'],
            buttons: {
              [`customColorPicker_${field}`]: function () {
                let button = $.summernote.ui.button({
                  contents: `<input type="color" id="custom-color-picker-${field}" class="note-btn-custom"
                                          style="font-size:5px !important;height:5px !important;width:5px !important" />`,
                  tooltip: 'Select Custom Color',
                  click: function () {
                    $(`#custom-color-picker-${field}`).on('input', function () {
                      let colorCode = $(this).val();
                      $(`#${field}`).summernote('editor.foreColor', colorCode);
                    });
                  }
                });
                return button.render();
              }
            },
            callbacks: {
              onInit: function () {
                // بعد ما الـ editor يجهز، بنظبط مكان النص
                $(`#${field}`).next('.note-editor').find('.note-editable').css({
                  'padding-top': '8px',
                  'vertical-align': 'top',
                  'line-height': '1.4',
                  'min-height': '100px'
                });
              },
              onChange: function (contents, $editable) {
                @this.set(field, contents);
              }
            }
          });

        });
      });
    </script>

  @endpush
</div>