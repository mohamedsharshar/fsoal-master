<div>


  <section class="faq-section">
    <div class="container">
   


                <div class="title-section">
                <h2>{{ __('ms_lang.fqtitle') }}</h2>
                  <p>{{ __('ms_lang.fqdescription') }}</p>

                </div>
				
				
				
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
