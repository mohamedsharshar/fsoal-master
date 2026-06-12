<div>
    @section('title')
        @lang('ms_lang.the_classes')
    @endsection

    <livewire:site::site.classes.teacher-search />

    <div class="class-group-section">
        <div class="container">
            <div class="row">

                <livewire:site::site.classes.filters />

                <div class="col-md-9">
                    <div class="row g-3 courses-cards">
                        @if ($classes->isEmpty())
                            <div class="col-12">
                                <div class="d-flex flex-column align-items-center justify-content-center py-5">
                                    <div class="bg-light p-4 rounded-4 shadow-sm text-center" style="max-width: 400px;">
                                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                        <h4 class="text-secondary mb-2">@lang('ms_lang.no_classes_found')</h4>
                                        <p class="text-muted mb-0">
                                            @lang('ms_lang.try_adjusting_filters_or_check_back_later')
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif


                        @foreach ($classes as $class)
                            @php
                                $classTitle = getLocalizedValue($class->title);
                                $subjectName = getLocalizedValue($class->subject->name);
                            @endphp

                            <div class="col-md-6 col-12">
                                <div class="course-card">

                                    <div class="course-card-header">
                                        <div class="course-card-header-img">
                                            <a href="{{ route('class-details', ['id' => $class->id]) }}"
                                                title="{{ $classTitle }}">
                                                <img src="{{ img_chk_exist($class->banner_path) }}"
                                                    alt="{{ $classTitle }} banner" loading="lazy" />
                                            </a>
                                        </div>

                                        @if ($class->discount_amount)
                                            <div class="discount-box">
                                                <p>{{ round((100 * $class->discount_amount) / $class->price_per_student) }}%
                                                </p>
                                            </div>
                                        @endif

                                        <div class="course-card-header-overlay">
                                            <div class="course-effort">
                                                <span>{{ $class->curriculum?->name }}</span>
                                            </div>

                                            <div class="course-effort">
                                                <span>@lang("ms_lang.$class->type")</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="course-card-content">
                                        <p>{{ $subjectName }}</p>
                                        <h6>{{ $classTitle }}</h6>

                                        @if (!empty($trimmedDescription))
                                            <p class="class-description">{{ $trimmedDescription }}</p>
                                        @endif

                                        <ul class="d-flex justify-content-start">
                                            <li>
                                                {{ $class->available_spots }} @lang('ms_lang.seat') /
                                                {{ $class->max_students }} @lang('ms_lang.seats')
                                            </li>

                                            @if ($class->type == 'package')
                                                <li>
                                                    @lang('ms_lang.from_to_date', [
                                                        'from' => parseDate($class->start_date)?->translatedFormat('d') ?? '',
                                                        'fromM' => parseDate($class->start_date)?->translatedFormat('M') ?? '',
                                                        'to' => parseDate($class->end_date)?->translatedFormat('d') ?? '',
                                                        'toM' => parseDate($class->end_date)?->translatedFormat('M') ?? '',
                                                    ])
                                                </li>
                                            @else
                                                <li>
                                                    @lang('ms_lang.in'): {{ parseDate($class->class_start_time)?->translatedFormat('d M') }}
                                                </li>
                                            @endif

                                            <li>
                                                {{ $class->duration_minutes }} {{ App::isLocale('ar') ? 'د' : 'm' }}
                                            </li>
                                        </ul>

                                        <div class="course-content-bottom">
                                            <a class="course-instructor"
                                                href="{{ route('teacher-details', base64_encode($class->teacher_id)) }}">
                                                <div class="course-instructor">
                                                    <img src="{{ img_chk_exist(@$class->teacher->img) }}"
                                                        href="{{ route('teacher-details', base64_encode($class->teacher_id)) }}"
                                                        alt="{{ @$class->teacher->name }} teacher image"
                                                        loading="lazy" />

                                                    <span class="instructor-name">
                                                        {{ @$class->teacher->name }}


                                                        <div class="rating-area">
                                                            <i class="fa-sharp fa-solid fa-star"></i>
                                                            <span>{{ $class->rating ?: '0' }}</span>
                                                        </div>
                                                    </span>
                                                </div>
                                            </a>
                                            <h4 class="course-price">
                                                <span class="price">{{ $class->price_per_student }}
                                                    <img src="{{ asset('flags/SAR.png') }}" alt="SAR"
                                                        style="width: 20px; height: 20px;">

                                                    <i class="sicon-sar"></i></span>
                                            </h4>
                                        </div>
                                        <a href="{{ route('class-details', ['id' => $class->id]) }}"
                                            class="rts-btn w-100 text-center">
                                            <i class="fal fa-globe"></i>
                                            @lang('ms_lang.details')
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        {{ $classes->links('components.layouts.pagination') }}

                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

@push('scripts')
    <script>
        var input = document.querySelector("#phone");
        window.intlTelInput(input, {
            // allowDropdown: false,
            // autoHideDialCode: false,
            // autoPlaceholder: "off",
            // dropdownContainer: document.body,
            // excludeCountries: ["us"],
            // formatOnDisplay: false,
            // geoIpLookup: function(callback) {
            //   $.get("http://ipinfo.io", function() {}, "jsonp").always(function(resp) {
            //     var countryCode = (resp && resp.country) ? resp.country : "";
            //     callback(countryCode);
            //   });
            // },
            // hiddenInput: "full_number",
            // initialCountry: "auto",
            // localizedCountries: { 'de': 'Deutschland' },
            // nationalMode: false,
            // onlyCountries: ['us', 'gb', 'ch', 'ca', 'do'],
            // placeholderNumberType: "MOBILE",
            // preferredCountries: ['cn', 'jp'],
            separateDialCode: true,
            utilsScript: "js/utils.js",
        });
    </script>
    <script src="{{ asset('auth/assets/js/rtl-range.js') }}"></script>
    <script src="https://code.jquery.com/jquery-2.1.1.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.9.0/moment-with-locales.js"></script>
    <script
        src="https://cdn.rawgit.com/Eonasdan/bootstrap-datetimepicker/e8bddc60e73c1ec2475f827be36e1957af72e2ea/src/js/bootstrap-datetimepicker.js">
    </script>

    <script>
        $(function() {
            $("#datetimepicker").datetimepicker({
                inline: true,
                sideBySide: true,
                format: "DD-MM-YYYY",
            });
            var cont = 0;
            $(".form-group").on("dp.show", function(e) {
                $("td.day").on("click", function(e) {
                    $("#response").text("day clicked " + cont);
                });
                ++cont;
                return true;
            });
        });

        $("#datetimepicker").on("dp.show", function(e) {
            highlight();
        });
        $("#datetimepicker").on("dp.update", function(e) {
            highlight();
        });
        $("#datetimepicker").on("dp.change", function(e) {
            highlight();
        });

        function highlight() {
            //generate date to highlight
            var today = new Date();
            // var dateToHilight = [];
            // today.setDate(today.getDate() - 5);

            //   for(var i=0;i<10;i++){
            //      var d = today.getDate();
            //      if(d<10)
            // 	d = "0"+d;
            //      var m = today.getMonth()+1;
            //      if(m<10)
            // 	m = "0"+m;
            //      var date = m+'/'+d+'/'+today.getFullYear();
            //      today.setDate(today.getDate() + 1);
            //      dateToHilight.push(date);
            //   }

            var dateToHilight = ["10/18/2020", "10/20/2020", "10/05/2020"];
            var array = $("#datetimepicker").find(".day").toArray();
            for (var i = 0; i < array.length; i++) {
                var date = array[i].getAttribute("data-day");
                if (dateToHilight.indexOf(date) > -1) {
                    array[i].style.background = "#000";
                    array[i].style.color = "#fff";
                    array[i].style.fontWeight = "bold";
                }
            }
        }
    </script>
@endpush
