<div>





  <div class="cards-add-area section-padding col-12">
    <div class="container">
        <div class="title-section special-yellow">
            <h2> {{__('ms_lang.how_it_works')}}</h2>
        </div>

        <div class="row">
            @foreach ($how_it_works as $index => $row)
            <div class="col-md-4">
                <div class="work-card">
                    <span class="number {{ $index == 1 ? 'bg-warning' : ($index == 2 ? 'bg-danger' : '') }}">
                        {{ $index + 1 }}
                    </span>
                    <h2>{{ $row->title }}</h2>
                    <p>{{ $row->description }}</p>

                    @if ($index == 0)
                    <div class="sooop-age">
                        @foreach ($most_rated_teachers as $teacher)
                        <div class="age-card">
                            <img src="{{  $teacher->getFirstMediaUrl('user_image') ?: GetDefaultProfileImage() }}" alt="{{ $teacher->name }}" />
                            <div class="content">
                                <div class="rating-and-price">
                                    <div class="rating-area">
                                        <span>4.5</span>
                                        <i class="fa-sharp fa-solid fa-star"></i>
                                    </div>
                                </div>
                                <h2>{{ $teacher->name }}</h2>
                                <p>{{ $teacher->about }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else

                    <img class="work-card-img" src="{{ $row->getFirstMediaUrl('how_it_works_image') }}" alt="{{ $row->title }}" />
                    @endif
                </div>
            </div>
            @endforeach
        </div>

    </div>
</div>



</div>
