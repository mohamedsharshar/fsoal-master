<div>

<div class="unlock-knowledge-section col-12">
    <div class="content-container">
        <div class="title-section special-blue">
<h2>{{ __('ms_lang.our_services') }}</h2>
        </div>


        <ul class="category-list nav nav-tabs" id="myTab" role="tablist">
            @foreach ($services as $index => $service)
            <li class="nav-item" role="presentation">
                <button
                    class="category-item nav-link {{ $index == 0 ? 'active' : '' }}"
                    id="tab-{{ $index }}"
                    data-bs-toggle="tab"
                    data-bs-target="#content-{{ $index }}"
                    type="button"
                    role="tab"
                    aria-controls="content-{{ $index }}"
                    aria-selected="{{ $index == 0 ? 'true' : 'false' }}">
                    {{ $service->getTranslation('title', app()->getLocale()) }}
                </button>
            </li>
            @endforeach
        </ul>

        <div class="courses-cards tab-content mt--0 visible" id="myTabContent">
            @foreach ($services as $index => $service)
            <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}"
                id="content-{{ $index }}"
                role="tabpanel"
                aria-labelledby="tab-{{ $index }}">
                <div class="carousel-container">
                    <div class="str-content">
                        <div class="str-img">
                            @if ($service->link !=null)
                            <div class="video-box sal-animate" data-sal-delay="150" data-sal="slide-down" data-sal-duration="800">
                                <div class="inner">
                                    <div class="thumb">
                                        <img src="{{ asset('modules/site/images/sc3.png') }}" alt="About Image" />
                                        <a href="{{ $service->link }}" class="popup-icon video-popup-activation">
                                            <i class="icon-18"></i>
                                        </a>
                                    </div>
                                    <div class="loading-bar">
                                        <span></span>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <img src="{{ $service->getFirstMediaUrl('how_it_works_image') ?? asset('modules/site/images/default.png') }}" alt="{{ $service->getTranslation('title', app()->getLocale()) }}" />
                        </div>

                        <div class="content">


                            <p>{!! $service->getTranslation('description', app()->getLocale()) !!}</p>

                            <a href="{{ url($service->link ?? '/') }}" class="rts-btn mt-3">

                               {{ __('ms_lang.book_a_seat') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
  </div>



</div>
