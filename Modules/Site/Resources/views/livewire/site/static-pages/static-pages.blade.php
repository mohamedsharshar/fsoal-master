<div>

<div>


  <section class="faq-section">
    <div class="container">



        @if(isset($faqs[0]->type) && $faqs[0]->type == 'faqs')

                <div class="title-section">
                <h2>{{ __('ms_lang.fqtitle') }}</h2>
                  <p>{{ __('ms_lang.fqdescription') }}</p>

                </div>

        @elseif(isset($faqs[0]->type) && $faqs[0]->type == 'privacy_policy')

                <div class="title-section">
                <h2>{{ __('ms_lang.privacy_policy') }}</h2>
                  {{-- <p>{{ __('ms_lang.privacy_policy_description') }}</p> --}}

                </div>

        @elseif(isset($faqs[0]->type) && $faqs[0]->type == 'terms_and_conditions')

                <div class="title-section">
                <h2>{{ __('ms_lang.terms_and_conditions') }}</h2>
                  {{-- <p>{{ __('ms_lang.terms_and_conditions_description') }}</p> --}}

                </div>
        @else

                <div class="title-section">
                   <p> no data found</p>
                   <a href="{{url('/') }}"><i class="fa fa-home" >    </i> </a>
                  </div>

        @endif




      <div class="accordionss" id="faqAccordion">



@if(count($faqs) > 0)
    @foreach($faqs as $index => $faq)
        <div class="accordionss-item">
            <h2 class="accordionss-header" id="q{{ $index }}">
                <button class="accordionss-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#a{{ $index }}">
                    {{ $faq->question[app()->getLocale()] ?? '' }}
                </button>
            </h2>
            <div id="a{{ $index }}" class="accordionss-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordionss-body">
                    {!! $faq->answer[app()->getLocale()] ?? '' !!}
                </div>
            </div>
        </div>
    @endforeach
@endif



      </div>
    </div>
  </section>

</div>


</div>
