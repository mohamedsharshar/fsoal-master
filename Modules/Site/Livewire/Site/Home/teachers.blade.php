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
                        <a href="#" class="thumbnail">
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
                    <a href="#">
                        <h5 class="title">{{ $teacher->name }}</h5>
                    </a>
                                  
                    <p>{{$teacher->curriculumSubjects[0]->subject->name ?? '-'}}</p>
                    <div class="cdoxsss">
                        <div class="cdox">{{count($teacher->teacher_lessons)?? '0'}} 
                          {{__('ms_lang.lessons')}}
                        </div>
                        <div class="cdox">
                          <div class="cdox">{{ $teacher->unique_learners_count ?? '0' }}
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
