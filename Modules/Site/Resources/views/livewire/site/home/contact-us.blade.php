
@section('title')
    @lang('ms_lang.contact_us')
@endsection
<div>
<!-- Section 1-->
<div class="banner-area-one v-2 shape-move col-12" style="background: url(https://fsoal.sys-web.net/modules/site/images/bg.png);">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-md-6 col-12">
                <div class="banner-content">
                    <h2 class="text-black pe-5" style="font-weight: 600;">{!! __('ms_lang.conversation_heading') !!}</h2>
                    <p class="disc">{!! __('ms_lang.contact_desc') !!}</p>
                </div>
            </div>

            <div class="col-md-6 col-12">
                <div class="banner-img">
                    <div class="img">
                        <img src="https://fsoal.sys-web.net/uploads/contactus.png" alt="banner main">
                    </div>
                    <div class="shape-groupa shape-image">
                        <img class="shape" src="https://fsoal.sys-web.net/uploads/36/01K33R1GXEKJ3XVFT2EYX4BMEH.png"  data-speed="0.06" alt="banner shape" style="transform: matrix(1, 0, 0, 1, -40.78, -15.09); z-index:3;">
                        <img class="shape" src="https://fsoal.sys-web.net/uploads/38/01K33R1GZ4PSR6SMEMHKNWEWR6.png" data-speed="0.06" alt="banner shape" style="transform: matrix(1, 0, 0, 1, -500.78, 400.09); z-index:-1;">
                        <img class="shape" src="https://fsoal.sys-web.net/uploads/39/01K33R1GZM6SRDTA75GP44J790.png" data-speed="0.06" alt="banner shape" style="transform: matrix(1, 0, 0, 1, 330.78, -350.09); z-index:-1;">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- form -->
<div style="max-width:100%; margin:2rem auto; background:white; padding:3rem;">
    <form class="row g-4 m-auto rounded-4 p-5" style="width: 90%; border:2px solid #e2e8f0;">

        <!-- Name -->
        <div class="col-lg-6">
            <label style="display:block; font-weight:bold; color:#222; margin-bottom:0.5rem; font-size:1.5rem;">
                {{ __('ms_lang.name') }} <span style="color:#dc2626;">*</span>
            </label>
            <input type="text" wire:model.live="name" placeholder="{{ __('ms_lang.placeholder_name') }}"
                style="width:100%; padding:2.4rem 1rem; font-size:1.4rem; border:2px solid #e2e8f0; border-radius:1rem; transition:all 0.3s;"
                onfocus="this.style.borderColor='#a78bfa'; this.style.boxShadow='0 0 0 0.35rem rgba(167,139,250,0.25)'"
                onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- Email -->
        <div class="col-lg-6">
            <label style="display:block; font-weight:bold; color:#222; margin-bottom:0.5rem; font-size:1.5rem;">
                {{ __('ms_lang.email') }} <span style="color:#dc2626;">*</span>
            </label>
            <input type="email" wire:model.live="email" placeholder="{{ __('ms_lang.placeholder_email') }}"
                style="width:100%; padding:2.4rem 1rem; font-size:1.4rem; border:2px solid #e2e8f0; border-radius:1rem; transition:all 0.3s;"
                onfocus="this.style.borderColor='#a78bfa'; this.style.boxShadow='0 0 0 0.35rem rgba(167,139,250,0.25)'"
                onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- Inquiry Type -->
        <div class="col-lg-6">
            <label style="display:block; font-weight:bold; margin-bottom:0.5rem; font-size:1.5rem;">
                {{ __('ms_lang.inquiry_type') }}
            </label>
            <select style="width:100%; padding:0 1rem; font-size:1.4rem; border:2px solid #e2e8f0; border-radius:1rem; color:#64748b; transition:all 0.3s; background:white;"
                    onfocus="this.style.borderColor='#a78bfa'; this.style.boxShadow='0 0 0 0.35rem rgba(167,139,250,0.25)'"
                    onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'"
                    onchange="if(this.value !== '') this.style.color='#1e293b'; else this.style.color='#64748b';"
                    wire:model.live="type">
                <option value="">{{ __('ms_lang.select_inquiry') }}</option>
                <option value="مشكلة تقنية">{{ __('ms_lang.technical_issue') }}</option>
                <option value="استفسار عن الدروس">{{ __('ms_lang.lesson_inquiry') }}</option>
                <option value="شكوى">{{ __('ms_lang.complaint') }}</option>
                <option value="اقتراح">{{ __('ms_lang.suggestion') }}</option>
            </select>
            @error('type') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- Subject -->
        <div class="col-lg-6">
            <label style="display:block; font-weight:bold; margin-bottom:0.5rem; font-size:1.5rem;">
                {{ __('ms_lang.subject') }}
            </label>
            <input type="text" wire:model.live="subject" placeholder="{{ __('ms_lang.placeholder_subject') }}"
                style="width:100%; padding:2.4rem 1rem; font-size:1.4rem; border:2px solid #e2e8f0; border-radius:1rem; transition:all 0.3s;"
                onfocus="this.style.borderColor='#a78bfa'; this.style.boxShadow='0 0 0 0.35rem rgba(167,139,250,0.25)'"
                onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
            @error('subject') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- Message -->
        <div class="col-12">
            <label style="display:block; font-weight:bold; margin-bottom:0.5rem; font-size:1.5rem;">
                {{ __('ms_lang.message') }}
            </label>
            <div style="background:#f1f5f9; border:2px solid #e2e8f0; border-bottom:none; border-radius:1.5rem 1.5rem 0 0; padding:0.2rem 2rem; display:flex; align-items:center; gap:0.75rem; flex-wrap:no-wrap; font-size:0.875rem; color:#64748b;">
                <select style="background:transparent; border:none; font-size:0.875rem;">
                    <option>Arial</option>
                </select>
                <span style="color:#cbd5e1;">|</span>
                <button type="button" style="background:none; border:none; font-weight:bold; color:#64748b;" onmouseover="this.style.color='#8b5cf6'" onmouseout="this.style.color='#64748b'">B</button>
                <button type="button" style="background:none; border:none; font-style:italic; color:#64748b;" onmouseover="this.style.color='#8b5cf6'" onmouseout="this.style.color='#64748b'">I</button>
                <button type="button" style="background:none; border:none; text-decoration:underline; color:#64748b;" onmouseover="this.style.color='#8b5cf6'" onmouseout="this.style.color='#64748b'">U</button>
                <button type="button" style="background:none; border:none; color:#64748b;" onmouseover="this.style.color='#8b5cf6'" onmouseout="this.style.color='#64748b'">S</button>
                <span style="color:#cbd5e1;">|</span>
                <button type="button" style="background:none; border:none; color:#64748b;" onmouseover="this.style.color='#8b5cf6'" onmouseout="this.style.color='#64748b'">A</button>
                <button type="button" style="background:none; border:none; color:#64748b;" onmouseover="this.style.color='#8b5cf6'" onmouseout="this.style.color='#64748b'">Link</button>
                <button type="button" style="background:none; border:none; color:#64748b;" onmouseover="this.style.color='#8b5cf6'" onmouseout="this.style.color='#64748b'">Image</button>
                <button type="button" style="background:none; border:none; color:#64748b;" onmouseover="this.style.color='#8b5cf6'" onmouseout="this.style.color='#64748b'">List</button>
                <span style="color:#cbd5e1;">|</span>
                <button type="button" style="background:none; border:none; color:#64748b;" onmouseover="this.style.color='#8b5cf6'" onmouseout="this.style.color='#64748b'">Align Left</button>
                <button type="button" style="background:none; border:none; color:#64748b;" onmouseover="this.style.color='#8b5cf6'" onmouseout="this.style.color='#64748b'">Align Center</button>
                <button type="button" style="background:none; border:none; color:#64748b;" onmouseover="this.style.color='#8b5cf6'" onmouseout="this.style.color='#64748b'">Align Right</button>
            </div>
            <textarea rows="8" wire:model.live="smessage" placeholder="{{ __('ms_lang.placeholder_message') }}"
                style="width:100%; min-height:200px; padding:.5rem; font-size:1.4rem; border:2px solid #e2e8f0; border-top:none; border-radius:0 0 1.5rem 1.5rem; resize:none; transition:all 0.3s;"
                onfocus="this.style.borderColor='#a78bfa'; this.style.boxShadow='0 0 0 0.35rem rgba(167,139,250,0.25)'"
                onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none'">
            </textarea>
            @error('smessage') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <!-- Submit Button -->
        <div class="col-12 text-end mt-4">
            <button type="submit" wire:click.prevent="submitForm"
                    style="background:#7A57D9; color:#fff; font-weight:500; padding:0.75rem 5.5rem; border:none; border-radius:.5rem; font-size:1.4rem; transition:all 0.3s;"
                    onmouseover="this.style.background='#7c3aed'; this.style.transform='translateY(-2px)'; this.style.boxShadow='0 10px 20px rgba(139,92,246,0.3)'"
                    onmouseout="this.style.background='#8b5cf6'; this.style.transform='translateY(0)'; this.style.boxShadow='none'"
                    wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="submitForm">{{ __('ms_lang.submit') }}</span>
                <span wire:loading wire:target="submitForm">{{ __('ms_lang.sending') }}</span>
            </button>

            @if (session()->has('message'))
                <div class="alert alert-success mt-3">
                    {{ session('message') }}
                </div>
            @endif
        </div>
    </form>
</div>












</div>

