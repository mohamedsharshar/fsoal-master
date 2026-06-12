<div>
<!-- service area start -->
<div class="rts-service-area rts-section-gap no-mob col-12">
    <div class="container">
        <div class="title-section">
            <h2>{{__('ms_lang.explore_most_popular_subjects')}}</h2>
        </div>

        <div class="row row-cols-md-4 row-cols-2 justify-content-center">
            @foreach ($subjects as $subject)
            <div class="col">
                <a href="{{ route('classes.index', ['filterSubjects[0]' => $subject->id]) }}" class="category-style-one">                    <div class="icon-cat">
                    <div class="icon-cat">
                        <img src="{{ $subject->getFirstMediaUrl('subject_images') }}"
                        alt="{{ $subject->getTranslation('name', 'ar') }}" />
                    </div>
                    <h5 class="title">{{ $subject->getTranslation('name', 'ar') }}</h5>
                    <span>{{ $subject->getTranslation('description', 'ar') }}</span>
                </a>
            </div>
            @endforeach


            <div class="col-4 text-center">
                <a href="{{ route('classes.index') }}" class="rts-btn btn-border text-dark dark-text w-100">استكشاف جميع المواضيع</a>
            </div>
        </div>
    </div>
</div>
</div>
