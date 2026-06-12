<div>

  <!--  section area -->
        <div class="testimonials-area inb-ng">
            <div class="container">
                <div class="container">
                    
                    <h5 class="title text-right">
                        {{ __('ms_lang.discover_what_others_achieve') }}
                   </h5>

                    
                </div>




    <div class="owl-carousel custom-nav testimonials-slider">


   @if( count($userrates) > 0)
    @foreach($userrates as $rate)
                    <div class="item-slide">
                        <div class="single-testimonials-area-1">
                            <div class="feedback-author">
                                <img src="{{img_chk_exist($rate->user?->img)}}" alt="students-feedback" />
                                <div class="information">
                                    <h5 class="title">
                                      {{$rate->user?->name ?? ''}}
                                    </h5>
                                    
                                    <span> 
                                        {{$rate->stage?->name ?? ''}}
                                    </span>
                                    <div class="stars-area">
  {{-- ============= ========================= --}}
      {{renderStars($rate->rate)}}
        {{-- <span>{{$rate->rate}}</span> --}}
  {{-- ======================================== --}}
                                    </div>
                                </div>
                            </div>

                            <p class="disc">
                                     {{$rate->comment ?? ''}}
                            </p>
                        </div>
                    </div>
@endforeach                    
    @endif

    </div>

    

            </div>
        </div>
        <!--  section area -->

</div>
