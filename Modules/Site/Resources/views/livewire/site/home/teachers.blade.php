<div>

<div class="instrustor-area rts-section-gap col-12">
    <div class="container">
        <div class="title-section">
            <h2>
              {{__('ms_lang.teachers_section_title')}}
            </h2>
        </div>

        <div class="owl-carousel custom-nav teacher-slider">
            @foreach ($teachers as $teacher)
            <div class="ritem">
                <!-- single instrustor -->
                <div class="single-instructor">
                    <div class="thumbnail-img">
                        <a href="{{ route('teacher-details', base64_encode($teacher->id)) }}" class="thumbnail">
                            {{-- <img src="{{ $teacher->getFirstMediaUrl('user_image') ?: GetDefaultProfileImage() }}" alt="instructor" /> --}}
                            <img src="{{ img_chk_exist($teacher->img) }}" alt="instructor" />

                        </a>

                        <div class="rating-and-price">
                            <div class="rating-area">
                              <span>
                                {{ $teacher->user_average_rating ?? '0.0'}}
                              </span>
                              <i class="fa-sharp fa-solid fa-star"></i></div>
                        </div>
                    </div>
                    <a href="{{ route('teacher-details', base64_encode($teacher->id)) }}">
                        <h5 class="title">{{ $teacher->name }}</h5>
                    </a>
                    <p>{{$teacher->curriculumSubjects->take(2)->pluck('subject.name')->unique()->implode(App::isLocale('ar') ? '، ' : ', ') ?? '-'}}</p>
                    <div class="cdoxsss">
                        <div class="cdox">{{ $teacher->classesAsTeacher->count() ?: '0'}}
                          {{__('ms_lang.lessons')}}
                        </div>
                        <div class="cdox">
                          <div class="cdox">{{ $teacher->private_classes->count() ?: '0' }}
                                    {{__('ms_lang.learners')}}
                          </div>

                        </div>
                        <div class="cdox"> {{$teacher->curriculumSubjects[0]->curriculum->name ?? '-'}}  </div>
                    </div>
                </div>
                <!-- single instrustor end -->
            </div>
            @endforeach
        </div>
    </div>
</div>




</div>
