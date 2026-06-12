<x-filament-panels::page>
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="space-y-6">

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">معلومات الدرس</h2>

                <div class="space-y-4">
                    <div>
                        <p class="text-sm font-medium text-gray-400">وصف الرحلة:</p>
                        <p class="text-sm text-gray-500 mt-1">
                            {!! $package->short_description !!}

                        </p>
                    </div>

                    <div class="flex flex-wrap gap-4" style="margin-top:30px">
                        <!-- المنهج -->
                        <div
                            class="inline-flex items-center space-x-2 rtl:space-x-reverse bg-blue-50 border border-blue-200 rounded px-4 shadow-sm">
                            <div class="w-8 h-8 bg-white flex items-center justify-center">
                                <svg class="w-4 h-4" style="color: #7a57d9" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-gray-900">المنهج
                                    {{ @$package->curriculum->name }}</span>
                            </div>
                        </div>

                        <!-- المادة -->
                        <div
                            class="inline-flex items-center space-x-2 rtl:space-x-reverse bg-orange-50 border border-orange-200 rounded px-4 shadow-sm">
                            <div class="w-8 h-8 bg-white flex items-center justify-center">
                                <svg class="w-4 h-4" style="color: #7a57d9" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                    </path>
                                </svg>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-gray-900">{{ @$package->subject->name }}</span>
                            </div>
                        </div>

                        <!-- التاريخ -->
                        <div
                            class="inline-flex items-center space-x-2 rtl:space-x-reverse bg-blue-50 border border-blue-200 rounded px-4 shadow-sm">
                            <div class="w-8 h-8 bg-white flex items-center justify-center">
                                <svg class="w-4 h-4" style="color: #7a57d9" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-gray-900">
                                    @php
                                        $date = date('Y ,d F', strtotime($package->class_start_time));
                                        $englishMonths = [
                                            'January',
                                            'February',
                                            'March',
                                            'April',
                                            'May',
                                            'June',
                                            'July',
                                            'August',
                                            'September',
                                            'October',
                                            'November',
                                            'December',
                                        ];
                                        $arabicMonths = [
                                            'يناير',
                                            'فبراير',
                                            'مارس',
                                            'أبريل',
                                            'مايو',
                                            'يونيو',
                                            'يوليو',
                                            'أغسطس',
                                            'سبتمبر',
                                            'أكتوبر',
                                            'نوفمبر',
                                            'ديسمبر',
                                        ];
                                        echo str_replace($englishMonths, $arabicMonths, $date);
                                    @endphp
                                </span>
                            </div>
                        </div>

                        <!-- التوقيت -->
                        <div
                            class="inline-flex items-center space-x-2 rtl:space-x-reverse bg-blue-50 border border-blue-200 rounded px-4 shadow-sm">
                            <div class="w-8 h-8 bg-white flex items-center justify-center">
                                <svg class="w-4 h-4" style="color: #7a57d9" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-gray-900">{{ @$package->duration_minutes }} د/
                                    {{ $package->schedule_time }}</span>
                            </div>
                        </div>

                        <!-- الصف -->
                        <div
                            class="inline-flex items-center space-x-2 rtl:space-x-reverse bg-red-50 border border-red-200 rounded px-4 shadow-sm">
                            <div class="w-8 h-8 bg-white flex items-center justify-center">
                                <svg class="w-4 h-4" style="color: #7a57d9" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                    </path>
                                </svg>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-gray-900">{{ @$package->gradeLevel->name }}</span>
                            </div>
                        </div>

                        <!-- عدد الطلاب -->
                        <div
                            class="inline-flex items-center space-x-2 rtl:space-x-reverse bg-purple-50 border border-purple-200 rounded px-4 shadow-sm">
                            <div class="w-8 h-8 bg-white flex items-center justify-center">
                                <svg class="w-4 h-4" style="color: #7a57d9" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                    </path>
                                </svg>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-gray-900">{{ @$package->max_students }} طالب</span>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
            @php
                $lesson = $package->lessonPlan ?? null;

                // Helper function صغيرة تتعامل مع الحقول
                function parseLessonValue($value, $lang = 'ar')
                {
                    if (is_null($value)) {
                        return '';
                    }
                    if (is_array($value)) {
                        return $value[$lang] ?? '';
                    }
                    if (is_string($value)) {
                        $decoded = json_decode($value, true);
                        return $decoded[$lang] ?? '';
                    }
                    return '';
                }
            @endphp

            <div class="max-w-full">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- ماذا ستتعلم -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">ماذا ستتعلم</h2>

                        <div class="space-y-3">
                            @if ($lesson && $lesson->objectives)
                                {{ strip_tags($lesson->objectives) }}
                            @else
                                <p class="text-sm text-gray-500">لا توجد بيانات حتى الآن.</p>
                            @endif
                        </div>
                    </div>

                    <!-- خطة الدرس -->
                    @if ($package->type == 'class')
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">خطة الدرس</h2>

                            <div class="space-y-4">
                                @if ($lesson)
                                    <!-- عنوان الدرس -->
                                    <div class="flex items-start space-x-3 rtl:space-x-reverse">
                                        <div
                                            class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mt-1">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                                </path>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="text-md font-medium text-gray-700">عنوان الدرس</h3>
                                            <p class="text-sm text-gray-600 mt-1">
                                                {!! $lesson->title !!}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- الأنشطة -->
                                    @if ($lesson->activities)
                                        <div class="flex items-start space-x-3 rtl:space-x-reverse">
                                            <div
                                                class="flex-shrink-0 w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mt-1">
                                                <svg class="w-4 h-4 text-green-600" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                            <div class="flex-1">
                                                <h3 class="text-md font-medium text-gray-700">الأنشطة</h3>
                                                <p class="text-sm text-gray-600 mt-1">
                                                    {!! parseLessonValue($lesson->activities) !!}
                                                </p>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- التقييم -->
                                    @if ($lesson->assessment)
                                        <div class="flex items-start space-x-3 rtl:space-x-reverse">
                                            <div
                                                class="flex-shrink-0 w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mt-1">
                                                <svg class="w-4 h-4 text-purple-600" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div class="flex-1">
                                                <h3 class="text-md font-medium text-gray-700">التقييم</h3>
                                                <p class="text-sm text-gray-600 mt-1">
                                                    {!! parseLessonValue($lesson->assessment) !!}
                                                </p>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($lesson->homework()->first())
                                        <div class="flex items-start space-x-3 rtl:space-x-reverse">
                                            <div
                                                class="flex-shrink-0 w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mt-1">
                                                <svg class="w-4 h-4 text-purple-600" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div class="flex-1">
                                                <h3 class="text-md font-medium text-gray-700">@lang('ms_lang.homework')</h3>
                                                <p class="text-sm text-gray-600 mt-1">
                                                    {{ $lesson->homework()->first()->title }}
                                                </p>
                                            </div>
                                        </div>
                                    @endif
                                @else
                                    <p class="text-sm text-gray-500">لا توجد بيانات للدرس حالياً.</p>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4">خطة الدرس</h2>

                            <div class="space-y-4">
                                <!-- عنوان الدرس -->
                                @foreach ($package->units->sortBy('order') as $unit)
                                    <div class="flex items-start space-x-3 rtl:space-x-reverse">
                                        <div
                                            class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mt-1">
                                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                                </path>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="text-md font-medium text-gray-700">عنوان الوحدة</h3>
                                            <p class="text-sm text-gray-600 mt-1">
                                                {!! $unit->title !!}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>


            <!-- وصف المادة -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mt-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-3">وصف المادة</h2>

                @php
                    $descriptionText = '';
                    $rawDescription = $package->short_description ?? null;

                    if ($rawDescription) {
                        // If it's a JSON string, decode it
    if (is_string($rawDescription)) {
        $decoded = json_decode($rawDescription, true);
        if (is_array($decoded)) {
            $descriptionText = $decoded['ar'] ?? ($decoded['en'] ?? (reset($decoded) ?? ''));
        } else {
            $descriptionText = $decoded ?: $rawDescription;
        }
    }
    // If it's already an array
                        elseif (is_array($rawDescription)) {
                            $descriptionText =
                                $rawDescription['ar'] ?? ($rawDescription['en'] ?? (reset($rawDescription) ?? ''));
                        }
                    }
                @endphp

                @if (!empty($descriptionText))
                    <div class="text-sm text-gray-700">
                        {!! $descriptionText !!}
                    </div>
                @else
                    <p class="text-sm text-gray-500">لا يوجد وصف متاح</p>
                @endif

                <!-- <div class="text-left mt-3">
                    <a href="#" class="text-sm text-cyan-600 hover:underline font-medium">عرض المزيد</a>
                </div> -->
            </div>

            <!-- سجل الطلاب -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mt-6 w-full">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">سجل الطلاب</h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-right text-gray-600 border-t border-gray-200">
                        <thead class="text-xs text-gray-500 uppercase bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3">الاسم</th>
                                <th scope="col" class="px-6 py-3">حالة الدفع</th>
                                <th scope="col" class="px-6 py-3">تاريخ التسجيل</th>
                                <th scope="col" class="px-6 py-3">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($package->enrollments->count() > 0)
                                @foreach ($package->enrollments as $enrollment)
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="px-6 py-4 font-medium text-gray-900">
                                            {{ @$enrollment->student->name }} </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">{{ @$enrollment->status }}</span>
                                        </td>
                                        <td class="px-6 py-4"> {{ @$package->subject->name }} </td>
                                        <td class="px-6 py-4 text-center">
                                            <button class="text-gray-400 hover:text-gray-600">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M12 6v.01M12 12v.01M12 18v.01"></path>
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach

                            @endif




                        </tbody>
                    </table>
                </div>
            </div>


        </div>
    </div>

</x-filament-panels::page>
