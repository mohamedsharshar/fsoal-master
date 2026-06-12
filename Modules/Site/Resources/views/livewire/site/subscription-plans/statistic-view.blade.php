<div>

<div class="shoot-section">

  <div class="container text-center">
    <div class="row g-4 justify-content-center">


      @if(count($statistics) > 0)
      @foreach($statistics as $sta)
---
      <div class="col-md-3">
        <div class="card-custom bg-white">
          <img src="{{img_chk_exist($sta->img)}}" alt="icon" class="card-icon">
          <h3 class="fw-bold">{{$sta->percent ?? '-'}}</h3>
          <p class="mt-2">{{$sta->title[app()->getLocale()] ?? '-'}}</p>
        </div>
      </div>

    @endforeach
    @endif
    

	  </div>
	  
	  
	     <div class="row g-4 justify-content-center">

	      <div class="col-md-4">
	      <div class="mt--30">
      <a href="" class="rts-btn w-100">اشترك</a>
    </div>
   </div>
   
    </div>

    <!-- Button -->

  </div>


  </div>

</div>
