<div>



@section('title',__('ms_lang.Subscription Plans') )



  <section class="price-section">
  
  <img class="price-bgg" src="{{asset('uploads/frame.png')}}" />
  
    <!-- Price Plans -->
  <div class="or-pric text-center">
    <div class="container">
      
{!! __('ms_lang.invest_title') !!}
{!! __('ms_lang.invest_subtitle') !!}
{!! __('ms_lang.invest_paragraph') !!}

    </div>
  </div>
  
    <div class="container">
      <div class="row g-0 justify-content-center">



@if($subscription->get(0))
        <!-- Plan 1 -->
        <div class="col-md-4">
          <div class="pricing-card ">
		  <div class="price-to">
            <h3>{{$subscription->get(0)?->name}}</h3>
            <div class="price"><span>
              {{$subscription->get(0)?->price_per_month}}
              <i class="sicon-sar"></i></span> /شهريا</div>
			</div>
			
				  <div class="price-bot">
            <ul class="list-unstyled">
            {!! $subscription->get(0)?->sitefeatures !!}
            </ul>
            <button class="rts-btn btn-border w-100">اختر</button>
				</div>
          </div>
        </div>

@endif




@if($subscription->get(2))
        <!-- Featured Plan -->
        <div class="col-md-4">
          <div class="pricing-card featured ">
		  <span class="badge-top">الأكثر شعبية <span><img src="assets/images/stars.png" alt=""></span>
		  
                                    <div class="discount-box">
                                        <p>25 % خصم</p>
                                    </div>

		  
		  </span>
		   <div class="price-to">
            
            <h3> {{ $subscription->get(2)?->name ?? ''}}</h3>
            <div class="price"><span>
            {{$subscription->get(2)?->price_per_month ?? ''}}
              <i class="sicon-sar"></i></span> /شهريا</div>
			</div>
			  <div class="price-bot">
			
            <ul class="list-unstyled">
              {!! $subscription->get(2)?->sitefeatures !!}
            </ul>
            <button class="rts-btn w-100">اختر</button>
          </div> </div>
        </div>


@endif






@if($subscription->get(1))
        <!-- Plan 3 -->
        <div class="col-md-4">
          <div class="pricing-card ">
		  

		   <div class="price-to">
        
            <h3> {{$subscription->get(1)?->name}}</h3>
          
            <div class="price"><span>
            {{$subscription->get(1)?->price_per_month}}
              <i class="sicon-sar"></i></span> /شهريا</div>
			</div>
     <div class="price-bot">			
            <ul class="list-unstyled">
                {!! $subscription->get(1)?->sitefeatures !!}
            </ul>
            <button class="rts-btn btn-border w-100">اختر</button>
          </div> </div>
        </div>

@endif

      </div>
    </div>
  </section>







  <!-- FAQ -->
{{-- ============================================ --}}
      <livewire:site::site.subscription-plans.f-q />

{{-- ======================================================== --}}



      

{{-- cheivements --}}

{{-- ============================================ --}}
      <livewire:site::site.subscription-plans.others-achievment />

{{-- ======================================================== --}}







{{-- ==statistics  --}}
  
      <livewire:site::site.subscription-plans.statistic-view />


{{-- ========================== --}}


</div>
