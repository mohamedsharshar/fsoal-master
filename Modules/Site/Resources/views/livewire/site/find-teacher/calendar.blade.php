 <div>

    <style>
.time-slots {
    overflow-y: auto;
    max-height: 220px;
    margin-top: 50px;


    scrollbar-width: thin;
    scrollbar-color: lightblue transparent;
}


.time-slots::-webkit-scrollbar {
    width: 1px;
}

.time-slots::-webkit-scrollbar-track {
    background: transparent;
}

.time-slots::-webkit-scrollbar-thumb {
    background-color: lightblue;
    border-radius: 1px;
}


.time-slots::-webkit-scrollbar-thumb:hover {
    background-color: #66ccff;
}
</style>

    <style>
        .calendar-layout {
            display: flex;
            gap: 20px;
            max-width: 100%;
            flex-wrap: wrap;
        }

        .time-section {
            flex: 0 0 180px;
            min-width: 180px;
        }

.calendar-section {
    flex: 1;
    min-width: 200px;
}

        .time-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }

        .time-slots {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 15px;
        }

        .time-slot {
            padding: 12px 16px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
            background: white;
            font-size: 14px;
            font-weight: 500;
        }

        .time-slot:hover {
            border-color: #000;
            background-color: #f8f9fa;
        }

        .time-slot.selected {
            /* border-color: #6f42c1;
            background-color: #6f42c1; */
            border-color: #000;
            background-color: #000;
            color: white;
        }

        .no-times {
            color: #999;
            font-size: 14px;
            text-align: center;
            padding: 20px 0;
        }

        .complete-btn {
            display: block;
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            text-decoration: none;
            text-align: center;
            border-radius: 8px;
            font-weight: 500;
            transition: background 0.2s ease;
        }

        .complete-btn:hover {
            background: #0056b3;
            color: white;
        }

        .calendar-container {
            background: white;
            border-radius: 12px;
            padding: 20px;
            /* box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08); */
            width: 100%;
        }

        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .nav-btn {
            width: 36px;
            height: 36px;
            border: none;
            background: #f8f9fa;
            border-radius: 50%;
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .nav-btn:hover {
            background: #e9ecef;
        }

        .month-name {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .calendar-weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
            margin-bottom: 12px;
        }

        .weekday {
            text-align: center;
            font-weight: 600;
            color: #666;
            padding: 8px 0;
            font-size: 13px;
        }

        .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
        }

        .calendar-day {
            aspect-ratio: 1;
            transform: scale(.90);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.2s ease;
            font-weight: 500;
            font-size: 14px;
            position: relative;
            color: #000
        }

        .calendar-day:hover:not(.past-day):not([style*="pointer-events"]) {
            background-color: #806969;
            color: white;
        }

        .calendar-day.other-month {
            color: gray;
        }

        .calendar-day.past-day {
            color: gray;
            cursor: not-allowed;
        }

        .calendar-day.selected {
            background-color:#7A57D9;
            color: white;
        }

        .calendar-day.available {
            background-color: #ddd8f9;
            /* border: 1px solid #7A57D9; */
            /* border-color: #000; */
            color:#7A57D9 ;
        }
        .calendar-day.available-past {
            /* background-color:#2ccf65; */
            /* border: 1px solid #000;
            border-color: #000; */
            color: gray;
        }

        .calendar-day.available:hover {
            background-color: #5a2d91;
        }
        /* Responsive Design */
        @media (max-width: 768px) {
            .calendar-layout {
                flex-direction: column;
                gap: 15px;
            }

            .time-section {
                flex: none;
                min-width: auto;
            }

            .time-slots {
                flex-direction: row;
                flex-wrap: wrap;
                gap: 8px;
            }

            .time-slot {
                flex: 1;
                min-width: calc(50% - 4px);
            }

            .calendar-container {
                padding: 15px;
            }

            .calendar-days {
                gap: 2px;
            }

            .calendar-day {
                font-size: 13px;
            }
        }

        @media (max-width: 480px) {
            .time-slot {
                min-width: 100%;
            }

            .calendar-container {
                padding: 10px;
            }

            .weekday {
                font-size: 12px;
                padding: 6px 0;
            }

            .calendar-day {
                font-size: 12px;
            }


            .calendar-day.available {
    border: 1px solid #3b82f6;
    background-color: transparent; /* just a border */
    color: #333;
}

/* Put this AFTER available */
.calendar-day.selected {
    background-color: #3b82f6; /* blue highlight */
    color: white;
    border-color: #2563eb;
}

/* (optional) for available + selected combined */
.calendar-day.available.selected {
    background-color: #3b82f6 !important;
    color: white !important;
    border-color: #2563eb !important;
}






        }
    </style>
    <div class="col p-2">
        {{-- <a href="javascript:void(0)" class="mt-3 text-center w-100 d-block text-primary">

            {{ __('ms_lang.show_available_times') }}
        </a> --}}
    </div>



    <div class="row">
        <!-- Time Selection -->


        <div class="col-md-6 p-2">



{{-- <hr> --}}
<div class="col p-2 text-center">
   {{__('ms_lang.private_lesson')}}
</div>
<hr>


 {{-- <div class="time-slots" style="overflow-y: auto; max-height: 285px; scrollbar-width: thin;margin-top: 50px;direction: rtl;">

    @if(count($getRemainingAvailableSlots) > 0)

        @foreach($getRemainingAvailableSlots as $index => $time)
            @if($index % 3 == 0)
                @if($index > 0)
                    </div> <!-- close previous row -->
                @endif
                <div class="d-flex mb-2 justify-content-start"> <!-- start new row -->
            @endif

            <div class="time-slot p-2 m-1 text-center {{ $selectedTime === $time['time'] ? 'selected' : '' }}"
                 wire:click="selectTime('{{ $time['time'] }}', {{ $time['id'] }})"
                 style="flex: 0 0 calc(33.333% - 10px); box-sizing: border-box;">
                {{ $time['time'] }}
                {{ intval(Str::before($time['time'], ':')) < 12 ?  'AM' : 'PM' }}
            </div>


            @if($loop->last)
                </div> <!-- close last row -->
            @endif
        @endforeach
    @else
        <div class="time-slot text-center p-2">
            {{ __('ms_lang.no_available_times') }}
        </div>
    @endif
</div> --}}

<div class="time-slots container"
     style="overflow-y: auto; max-height: 285px; scrollbar-width: thin; margin-top: 50px; direction: rtl;">

    @if(count($getRemainingAvailableSlots) > 0)
        <div class="row g-2 col-12">
            @foreach($getRemainingAvailableSlots as $time)
                <div class="col-4">
                    <div class="time-slot p-2 text-center {{ $selectedTime === $time['time'] ? 'selected' : '' }}"
                         wire:click="selectTime('{{ $time['time'] }}', {{ $time['id'] }})"
                         style="cursor: pointer; border: 1px solid #ddd; border-radius: 4px;">
                        {{ $time['time'] }}
                        {{ intval(Str::before($time['time'], ':')) < 12 ?  'AM' : 'PM' }}
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="time-slot text-center p-2">
            {{ __('ms_lang.no_available_times') }}
        </div>
    @endif
</div>



{{-- ==================================== --}}

     @if($btn)
        {{-- <a href="#" class="rts-btn w-100 text-center mt-2" wire:click="modalbookLesson"
        data-bs-toggle="modal" data-bs-target="#book-ateacher">اكمل</a> --}}
                <a href="javascript:void(0)"
                    class="rts-btn w-100 text-center mt-2 d-flex align-items-center justify-content-center"
                    wire:click="modalbookLesson" wire:loading.attr="disabled" wire:target="modalbookLesson">

                    <span wire:loading.remove wire:target="modalbookLesson">
                        {{ __('ms_lang.book_lesson') }}
                    </span>

                    <span wire:loading wire:target="modalbookLesson">
                        <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                        {{ __('ms_lang.loading') }}
                    </span>
                </a>
            @endif


        </div>




        <!-- Calendar -->
        <div class="col-md-6">

                                                       <div class="calendar-header">
                                                            <button wire:click="previousMonth"
                                                                class="btn btn-link">
                                                                    <i class="fa-solid fa-chevron-left" style="color:#333;font-size:16px" ></i>

                                                            </button>
                                                            <span class="mb-0">{{ $monthName }}</span>
                                                            <button wire:click="nextMonth"
                                                                class="btn btn-link">
                                                                    <i class="fa-solid fa-chevron-right" style="color:#333;font-size:16px" ></i>

                                                            </button>
                                                        </div>


            <div class="calendar-container">
                {{-- <!-- Calendar Header -->
                <div class="calendar-header">
                    <button wire:click="previousMonth" class="btn btn-link " >&lt;</button>
                    <span class="mb-0">{{ $monthName }}</span>
                    <button wire:click="nextMonth" class="btn btn-link " >&gt;</button>
                </div> --}}

                <!-- Days of Week -->
                <div class="calendar-weekdays">
                    <div class="weekday">Sa</div>

                    <div class="weekday">Su</div>
                    <div class="weekday">Mo</div>
                    <div class="weekday">Tu</div>
                    <div class="weekday">We</div>
                    <div class="weekday">Th</div>
                    <div class="weekday">Fr</div>
                </div>
<style>
    .calendar-day:hover {
    background-color: #000 !important;
}
</style>
                <!-- Calendar Days -->
                <div class="calendar-days">
                    @foreach ($weeks as $week)
                        @foreach ($week as $day)
                            <div
                              wire:key="calendar-day-{{ $day['date'] }}"
                            @if($day['isToday'] )

                                @if($selectedDate  === $day['date'])
                                    style="background-color: #7A57D9;"
                                @else
                                    style="text-decoration: underline;text-decoration-style:dotted;
                                    background:unset !important ;border: 1px solid #7A57D9;
                                    color: #7A57D9;"
                                @endif
                            @endif
                            class="calendar-day
                            {{ !$day['isCurrentMonth'] ? 'other-month' : '' }}
                            {{ $day['isPast'] ? 'past-day' : '' }}
                            {{-- {{ $selectedDate === $day['date'] ? 'selected' : '' }}
                            {{ in_array($day['date'], $availableDates) ? 'available' : '' }}" --}}
                                @if ($selectedDate === $day['date'])
                                    selected
                                @elseif (in_array($day['date'], $this->getAvailableDates())
                                && $day['isPast'])
                                    available-past
                                @elseif (in_array($day['date'], $availableDates))
                                    available
                                @endif"

                                wire:click="selectDate('{{ $day['date'] }}')"
                                {{ $day['isPast'] ? 'style=pointer-events:none' : '' }}>

                <span wire:loading.remove wire:target="selectDate('{{ $day['date'] }}')">
                    {{ $day['day'] }}
                </span>

                {{-- Loading state --}}
                <span wire:loading wire:target="selectDate('{{ $day['date'] }}')">
                    <div class="spinner-border spinner-border-sm" role="status"></div>
                </span>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
        </div>

    </div>
    <!-- Selected Values -->



    @if ($selectedDate || $selectedTime)
        <div class="mt-4 p-3 bg-light rounded col-12">

        @lang('ms_lang.date'): {{ $selectedDate }}

        @if($selectedTime)
       @lang('ms_lang.time'):
                {{ intval(Str::before($selectedTime, ':')) < 12
                    ?' '. $selectedTime . 'صباحا'
                    :' '. $selectedTime . 'مساء' }}

        @endif
        </div>
    @endif





    {{-- <!-- Modal -->
  <div class="modal fade book-modal" id="book-ateacher" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">

        <div class="modal-body p-5">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><i class="fal fa-times"></i></button>
          <div class="hhead">
            <h5 class="modal-title" id="exampleModalLabel">جلسة ارشادية</h5>
            <p>ا.محمد العتيبي - معلم رياضيات</p>

          </div>

          <div class="container p-0">
            <div class="row g-0">
              <div class="col-md-6">
                <div class="book-detailss">
                  <div class="bboox">
                    <p>التكلفة</p>
                    <span>234 <i class="sicon-sar"></i></span>
                  </div>

                  <div class="bboox">
                    <p>مدة الجلسة</p>
                    <span>30 دقيقة </span>
                  </div>


                  <div class="bboox">
                    <p>المادة</p>
                    <span>احصاء<span>
                  </div>

                </div>

              </div>

              <div class="col-md-6">
                <div class="book-consel">
                  <div class="book-container step">
                    <p>الخطوة 1 من 3</p>
                    <h4>اكمل عملية الدفع</h4>
                    <h4>التوقيت المحلي: (Africa/Cairo)<a href="" class="text-primary me-2">تغيير</a></h4>



                    <div class="form-group mt-4 mb-4 w-100">
                      <p class="w-100 border-0 border-bottom  pb-3"> july 2025 <i class="fal fa-angle-left" style="float: left;"></i></p>
                    </div>


                    <label for="">اختر المادة</label>
                    <div class="form-group mb-0">

                      <select class="nice-select" name="price">
                        <option>اختر</option>
                        <option value="فلسطين">فلسطين</option>
                        <option value="االاردن">االاردن</option>
                        <option value="المملكة العربية السعودية">السعودية</option>
                        <option value="مصر">مصر</option>
                        <option value="لبنان">لبنان</option>
                      </select>
                    </div>



                    <div class="wrap-card border-0">
                      <label for="">مدة الجلسة</label>
                      <label class="segmented" aria-label="اختيار مدة الحصة">
                        <input type="checkbox" aria-label="بدّل المدة" />

                        <div class="opt" data-second>
                          <span>30 دقيقة</span>
                          <small>— <span class="price-badge">50 <i class="sicon-sar"></i></span></small>
                        </div>
                        <div class="opt" data-first>
                          <span>60 دقيقة</span>
                          <small>— <span class="price-badge">50 <i class="sicon-sar"></i></span></small>
                        </div>

                        <span class="thumb" aria-hidden="true"></span>
                      </label>

                    </div>
                    <a href="#" class="rts-btn w-100 text-center next">اكمل</a>

                  </div>




                  <div class="book-container step">
                    <p>الخطوة 2 من 3</p>
                    <h4>اختر التاريخ </h4>
                    <h4>التوقيت المحلي: (Africa/Cairo)<a href="" class="text-primary me-2">تغيير</a></h4>



                    <div class="form-group mt-4 mb-4 w-100">
                      <p class="w-100 border-0 border-bottom pb-3"> july 2025 <i class="fal fa-angle-left" style="float: left;"></i></p>
                    </div>



                    <div class="form-group">
                      <div class="datetimepicker" id="picker2"></div>
                    </div>




                    <a href="#" class="rts-btn w-100 text-center next">اكمل</a>

                  </div>






                  <div class="book-container step">
                    <p>الخطوة 3 من 3</p>
                    <h4>اختر التاريخ الوقت</h4>
                    <h4>التوقيت المحلي: (Africa/Cairo)<a href="" class="text-primary me-2">تغيير</a></h4>



                    <div class="form-group mt-4 mb-4 w-100">
                      <p class="w-100 border-0 border-bottom pb-3"> اختر من الاوقات المتاحة ادناة <i class="fal fa-angle-left" style="float: left;"></i></p>
                    </div>



                    <div class="time-selection-container">
                      <h5>اختر من الأوقات المتاحة أدناه</h5>

                      <label for="time1" class="custom-checkbox">
                        <input type="radio" name="time" id="time1">
                        <span>3:30 مساء</span>
                      </label>

                      <label for="time2" class="custom-checkbox">
                        <input type="radio" name="time" id="time2">
                        <span>3:30 مساء</span>
                      </label>

                      <label for="time3" class="custom-checkbox">
                        <input type="radio" name="time" id="time3">
                        <span>3:30 مساء</span>
                      </label>

                      <label for="time4" class="custom-checkbox">
                        <input type="radio" name="time" id="time4">
                        <span>3:30 مساء</span>
                      </label>

                      <label for="time5" class="custom-checkbox">
                        <input type="radio" name="time" id="time5">
                        <span>3:30 مساء</span>
                      </label>

                      <label for="time6" class="custom-checkbox">
                        <input type="radio" name="time" id="time6">
                        <span>3:30 مساء</span>
                      </label>

                      <label for="time4" class="custom-checkbox">
                        <input type="radio" name="time" id="time4">
                        <span>3:30 مساء</span>
                      </label>

                      <label for="time5" class="custom-checkbox">
                        <input type="radio" name="time" id="time5">
                        <span>3:30 مساء</span>
                      </label>

                      <label for="time6" class="custom-checkbox">
                        <input type="radio" name="time" id="time6">
                        <span>3:30 مساء</span>
                      </label>


                      <label for="time4" class="custom-checkbox">
                        <input type="radio" name="time" id="time4">
                        <span>3:30 مساء</span>
                      </label>

                      <label for="time5" class="custom-checkbox">
                        <input type="radio" name="time" id="time5">
                        <span>3:30 مساء</span>
                      </label>

                      <label for="time6" class="custom-checkbox">
                        <input type="radio" name="time" id="time6">
                        <span>3:30 مساء</span>
                      </label>

                    </div>


                    <a href="pay.html" class="rts-btn w-100 text-center">اكمل عند الدفع</a>


                  </div>


                </div>




              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div> --}}
{{-- <div class="time-slots">
    <!-- your time slots go here -->
</div> --}}




</div>
