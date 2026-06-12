<div>


   @if( count($userrates) > 0)
        <div class="testimonials-area p-0 mt--50">

     <h5 class="title text-end">{{ __('ms_lang.students_opinions') }}</h5>

                <div class="owl-carousel custom-nav testimonials-slider-two">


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
  


        

            </div>
        </div>
          @endif
</div>
