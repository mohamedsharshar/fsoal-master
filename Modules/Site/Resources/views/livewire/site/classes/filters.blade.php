<div class="col-md-3">
    <style>
        .accordion-button:not(.collapsed) {
            background-color: #ddd;
        }
    </style>
    <div class="popup-side-filter">
        <span class="open-sidebar-filter no-desk">
            @lang('ms_lang.results_filter')
            <i class="fal fa-bars "></i>
        </span>

        <div class="sidebar-filter">
            <span class="close-sidebar-filter no-desk">
                <i class="fal fa-times"></i>
            </span>

            <div class="ss-accordion" id="filtersAccordion">
                <!-- الفلتر 1: التخصص -->
                <div class="ss-accordion-item">
                    <h2 class="ss-accordion-header" id="headingMajor">
                        <button class="ss-accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseMajor">
                            @lang('ms_lang.subjects')
                        </button>
                    </h2>
                    <div id="collapseMajor" class="ss-accordion-collapse collapse" data-bs-parent="#filtersAccordion">
                        <div class="ss-accordion-body">

                            @foreach ($subjects as $subject)
                                <div class="single-checkbox-filter mt--20">
                                    <div class="check-box">
                                        <input type="checkbox" id="subject-{{ $loop->iteration }}"
                                            value="{{ $subject->id }}" wire:model.change="$parent.filterSubjects" />
                                        <label
                                            for="subject-{{ $loop->iteration }}"><span>{{ $subject->name }}</span></label>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>

                <!-- الفلتر 2: الصف -->
                <div class="ss-accordion-item">
                    <h2 class="ss-accordion-header" id="headingGrade">
                        <button class="ss-accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseGrade">
                            @lang('ms_lang.grade_level')
                        </button>
                    </h2>
                    <div id="collapseGrade" class="ss-accordion-collapse collapse" data-bs-parent="#filtersAccordion">
                        <div class="ss-accordion-body">

                            @foreach ($grades as $grade)
                                <div class="single-checkbox-filter mt--20">
                                    <div class="check-box">
                                        <input type="checkbox" id="grade-{{ $loop->iteration }}"
                                            value="{{ $grade->id }}" wire:model.change="$parent.filterGrades" />
                                        <label
                                            for="grade-{{ $loop->iteration }}"><span>{{ $grade->name }}</span></label>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>

                <!-- الفلتر 3: اللغة -->
                <div class="ss-accordion-item">
                    <h2 class="ss-accordion-header" id="headingLanguage">
                        <button class="ss-accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseLanguage">
                            @lang('ms_lang.language')
                        </button>
                    </h2>
                    <div id="collapseLanguage" class="ss-accordion-collapse collapse"
                        data-bs-parent="#filtersAccordion">
                        <div class="ss-accordion-body">

                            @foreach ($langs as $lang)
                                <div class="single-checkbox-filter mt--20">
                                    <div class="check-box">
                                        <input type="checkbox" id="lang-{{ $loop->iteration }}"
                                            value="{{ $lang->lang }}" wire:model.change="$parent.filterLangs" />
                                        <label
                                            for="lang-{{ $loop->iteration }}"><span>{{ $lang->lang }}</span></label>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>

                <!-- الفلتر 4: التحدث -->
                {{-- <div class="ss-accordion-item">
                    <h2 class="ss-accordion-header" id="headingSpeaking">
                        <button class="ss-accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseSpeaking">
                            المعلم يتحدث
                        </button>
                    </h2>
                    <div id="collapseSpeaking" class="ss-accordion-collapse collapse"
                        data-bs-parent="#filtersAccordion">
                        <div class="ss-accordion-body">
                            <div class="single-checkbox-filter mt--20">
                                <div class="check-box">
                                    <input type="checkbox" id="type-11" />
                                    <label for="type-11"><span>رياضيات</span></label>
                                </div>
                            </div>

                            <div class="single-checkbox-filter mt--20">
                                <div class="check-box">
                                    <input type="checkbox" id="type-11" />
                                    <label for="type-11"><span>علوم</span></label>
                                </div>
                            </div>

                            <div class="single-checkbox-filter mt--20">
                                <div class="check-box">
                                    <input type="checkbox" id="type-11" />
                                    <label for="type-11"><span>لغة عربية</span></label>
                                </div>
                            </div>

                            <div class="single-checkbox-filter mt--20">
                                <div class="check-box">
                                    <input type="checkbox" id="type-11" />
                                    <label for="type-11"><span>لغة إنجليزية</span></label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}

                <!-- الفلتر 5: السعر -->
                <div class="ss-accordion-item">
                    <h2 class="ss-accordion-header" id="headingPrice">
                        <button class="ss-accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapsePrice">
                            @lang('ms_lang.Price')
                        </button>
                    </h2>
                    <div id="collapsePrice" class="ss-accordion-collapse collapse" data-bs-parent="#filtersAccordion">
                        <div class="ss-accordion-body">
                            <section class="range-slider" id="facet-price-range-slider"
                                data-options='{"output":{"prefix":""},"maxSymbol":""}'>
                                <input name="range-1" value="1" min="1" max="200" step="1"
                                    type="range" wire:model.change="$parent.fromPrice" />

                                <input name="range-2" value="200" min="1" max="200" step="1"
                                    type="range" wire:model.change="$parent.toPrice" />
                            </section>
                        </div>
                    </div>
                </div>

                <!-- الفلتر 6: التقييم -->
                <div class="ss-accordion-item">
                    <h2 class="ss-accordion-header" id="headingRating">
                        <button class="ss-accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseRating">
                            @lang('ms_lang.taecher_rate')
                        </button>
                    </h2>
                    <div id="collapseRating" class="ss-accordion-collapse collapse" data-bs-parent="#filtersAccordion">
                        <div class="ss-accordion-body">
                            <div class="rating-group mt-4">
                                <input disabled checked class="rating__input rating__input--none" name="rating3"
                                    id="rating3-none" value="0" type="radio" />
                                @for ($i = 1; $i <= 5; $i++)
                                    <label aria-label="{{ $i }} star" class="rating__label"
                                        for="rating3-{{ $i }}"><i
                                            class="rating__icon rating__icon--star fa fa-star"></i></label>
                                    <input class="rating__input" name="rating3" id="rating3-{{ $i }}"
                                        value="{{ $i }}" type="radio"
                                        wire:model.live="$parent.rateInput" />
                                @endfor

                            </div>
                             <button type="button" class="btn btn-sm btn-link p-0 ms-2 mr-3"
                                wire:click="resetfilterRATE" title="Reset rating" style="font-size:16px">
                                <i class="fa fa-undo" ></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- الفلتر 7: تاريخ بدء الدرس -->
                <div class="ss-accordion-item">
                    <h2 class="ss-accordion-header" id="headingDate">
                        <button class="ss-accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseDate">
                            @lang('ms_lang.start_date')
                        </button>
                    </h2>
                    <div id="collapseDate" class="ss-accordion-collapse collapse" data-bs-parent="#filtersAccordion">
                        <div class="ss-accordion-body">
                            <!--
                <input type="date" class="form-control">-->

                            <div class="form-group" wire:ignore>
                                <div id="datetimepicker"></div>
                            </div>
                            <input type="hidden" id="start_date" wire:model="$parent.fromDate">
                            <div id="response"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        Livewire.on('refreshDatepicker', function(date) {
            $('#datetimepicker').data("DateTimePicker").date(date);
        });

        document.addEventListener("livewire:load", function() {
            $('#datetimepicker').datetimepicker({
                format: 'Y-m-d',
                useCurrent: false
            });

            $('#datetimepicker').on("dp.change", function(e) {
                let date = e.date ? e.date.format('Y-m-d') : '';
                @this.set('start_date', date);
            });
        });
    </script>
@endpush
