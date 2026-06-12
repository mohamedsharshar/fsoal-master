@php
    $subject = \App\Models\Subject::find($get('subject_id'));
    $stage = \App\Models\Stage::find($get('grade_level_id'));
    $plan = \App\Models\LessonPlan::find($get('lesson_plan_id'));
    $curriculum = \App\Models\Curriculum::find($get('curriculum_id'));
    $type ??= 'class';
    $bannerUrl = null;
    if ($get('banner_path')) {
        // dd($get('banner_path'));
        $banner = collect($get('banner_path'))->first();
        if (is_string($banner)) {
            $bannerUrl = asset('uploads/' . $banner);
        } elseif ($banner instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
            $bannerUrl = $banner->temporaryUrl();
        }
    }
@endphp
<x-filament::grid class="gap-6">

    <!-- Main Content -->
    <x-filament::grid.column class="space-y-6">
        <!-- Course Header -->
        <x-filament::section class="overflow-hidden p-0">
            <div class="w-full">
                <img src="{{ $bannerUrl ?: 'https://placehold.co/800x400' }}" alt="Course Cover"
                    class="w-full h-64 object-cover" />
            </div>

            <div class="p-4 space-y-3">
                <h2 class="text-lg font-semibold text-gray-800">
                    {{ $subject?->name }} | {{ $get('title') }}
                </h2>
                <p class="text-gray-500 text-sm">
                    {!! $get('description') !!}
                </p>

                <div class="flex flex-wrap items-center gap-3 text-xs text-black">
                    <x-filament::badge color="black" class="bg-white shadow-lg"><x-filament::icon
                            icon="heroicon-o-book-open" class="w-5 inline-block"
                            style="color: rgba(122, 87, 217, 1); font-weight: 600;" />
                        {{ $curriculum?->name }}</x-filament::badge>
                    <x-filament::badge color="black" class="bg-white shadow-lg"><x-filament::icon
                            icon="heroicon-o-book-open" class="w-5 inline-block"
                            style="color: rgba(122, 87, 217, 1); font-weight: 600;" />
                        {{ $subject?->name }}</x-filament::badge>
                    <x-filament::badge color="black" class="bg-white shadow-lg"><x-filament::icon
                            icon="heroicon-o-calendar-days" class="w-5 inline-block"
                            style="color: rgba(122, 87, 217, 1); font-weight: 600;" />
                        {{ parseDate($get('class_start_time'))?->translatedFormat('M d, Y') }}</x-filament::badge>
                    <x-filament::badge color="black" class="bg-white shadow-lg"><x-filament::icon
                            icon="heroicon-o-clock" class="w-5 inline-block"
                            style="color: rgba(122, 87, 217, 1); font-weight: 600;" />
                        {{ $get('duration_minutes') }} /
                        {{ parseDate($get('class_start_time'))?->translatedFormat('h:i A') }}</x-filament::badge>
                    <x-filament::badge color="black" class="bg-white shadow-lg"><x-filament::icon
                            icon="heroicon-o-building-office" class="w-5 inline-block"
                            style="color: rgba(122, 87, 217, 1); font-weight: 600;" />
                        {{ $stage?->name }}</x-filament::badge>
                    <x-filament::badge color="black" class="bg-white shadow-lg"><x-filament::icon
                            icon="heroicon-o-users" class="w-5 inline-block"
                            style="color: rgba(122, 87, 217, 1); font-weight: 600;" />{{ $get('max_students') }}
                        @lang('ms_lang.student')</x-filament::badge>
                </div>
            </div>
        </x-filament::section>

        @if ($type == 'package')
            <div class="space-y-4">

                <x-filament::section class="p-0" compact>
                    <div dir="rtl">

                        <div dir="rtl" x-data="{ openSections: [] }">
                            {{-- Lessons List --}}
                            @foreach ($sections as $section)
                                @php
                                    $sectionId = 'section-' . $loop->index;
                                @endphp

                                <div
                                    class="border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden mb-3">
                                    {{-- Collapsible Header --}}
                                    <button type="button"
                                        class="w-full bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-750 p-4 flex items-center justify-between transition-colors"
                                        @click="openSections.includes('{{ $sectionId }}') ? openSections = openSections.filter(s => s !== '{{ $sectionId }}') : openSections.push('{{ $sectionId }}')"
                                        :aria-expanded="openSections.includes('{{ $sectionId }}')">
                                        <div class="flex items-center gap-3 flex-1">
                                            {{-- Expand/Collapse Icon --}}
                                            <svg class="w-5 h-5 text-gray-500 dark:text-gray-400 transition-transform"
                                                :class="{ 'rotate-180': openSections.includes('{{ $sectionId }}') }"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 9l-7 7-7-7" />
                                            </svg>

                                            {{-- Title and Count --}}
                                            <div class="text-right flex-1">
                                                <div class="w-full flex justify-between">
                                                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                                                        @lang('ms_lang.unit') {{ $loop->iteration }} -
                                                        {{ $section['title'] }}
                                                    </h3>
                                                    <span class="text-xs text-gray-500 dark:text-gray-400">
                                                        {{ count($section['lesson_plans']) }} @lang('ms_lang.from')
                                                        @lang('ms_lang.lectures')
                                                    </span>
                                                </div>


                                                @if (!empty($section['description']))
                                                    <p
                                                        class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed mt-1">
                                                        {!! Str::limit($section['description'], 100) !!}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </button>

                                    {{-- Collapsible Content --}}
                                    <div x-show="openSections.includes('{{ $sectionId }}')" x-collapse
                                        class="bg-gray-50 dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
                                        <div class="space-y-4">
                                            @php
                                                $lessons = \App\Models\LessonPlan::whereIn(
                                                    'id',
                                                    $section['lesson_plans'],
                                                )->get();
                                            @endphp

                                            {{-- Lessons --}}
                                            @foreach ($lessons as $lesson)
                                                <div class="bg-white dark:bg-gray-900 p-4">
                                                    <h4
                                                        class="text-base font-semibold text-gray-900 dark:text-white mb-2">
                                                        {{ $lesson->title }}
                                                    </h4>
                                                    <div
                                                        class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed mb-3">
                                                        {!! $lesson->objectives !!}
                                                    </div>
                                                    <div class="flex gap-3 items-center">
                                                        <x-filament::link icon="heroicon-o-document-text" size="sm"
                                                            color="gray">
                                                            معاينة
                                                        </x-filament::link>
                                                        <x-filament::link icon="heroicon-o-arrow-path" size="sm"
                                                            color="gray">
                                                            تعديل
                                                        </x-filament::link>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </x-filament::section>
            </div>
        @else
            <!-- خطة الدرس -->

            <x-filament::section>
                <x-slot name="heading">
                    <div class="flex items-center justify-between">
                        <span class="text-[28px] font-semibold">@lang('ms_lang.lesson_plan')</span>
                    </div>
                </x-slot>

                <div class="space-y-3">
                    <div class="flex items-start gap-2">
                        <x-filament::icon icon="heroicon-o-check-circle"
                            class="w-5 h-5 text-blue-500 mt-0.5 flex-shrink-0"
                            style="color: rgba(122, 87, 217, 1); font-weight: 600;" />
                        <h4 class="text-lg font-semibold">
                            {{ $plan?->title }}
                        </h4>
                    </div>

                    <div class="flex items-start gap-2">
                        {!! $plan?->description !!}
                    </div>

                    <div class="flex flex-col items-start gap-3 pt-2">
                        <div class="flex items-start gap-2">
                            <div class="flex items-start gap-2">
                                <x-filament::icon icon="heroicon-o-document-text" class="w-4 h-4 text-gray-400"
                                    style="color: rgba(122, 87, 217, 1); font-weight: 600;" />
                                <h5>
                                    @lang('ms_lang.exams')
                                </h5>
                            </div>
                            <div>
                                <a href="#" style="color: rgba(122, 87, 217, 1);"
                                    class="text-sm text-blue-600 hover:underline">معاينة</a>
                            </div>
                        </div>

                        <div class="flex items-start gap-2">
                            <div class="flex items-start gap-2">
                                <x-filament::icon icon="heroicon-o-link" class="w-4 h-4 text-gray-400"
                                    style="color: rgba(122, 87, 217, 1); font-weight: 600;" />
                                <h5>
                                    @lang('ms_lang.work_papers')
                                </h5>
                            </div>
                            <div>
                                <a href="#" style="color: rgba(122, 87, 217, 1);"
                                    class="text-sm text-blue-600 hover:underline">معاينة</a>
                            </div>
                        </div>
                    </div>
                </div>
            </x-filament::section>
        @endif


        <!-- ماذا ستتعلم -->
        <x-filament::section>
            <x-slot name="heading">
                <span class="text-lg font-semibold">@lang('ms_lang.what_will_you_learn')</span>
            </x-slot>

            <div class="grid md:grid-cols-2 gap-4">
                <!-- Right Column -->
                {!! $type == 'package' ? $get('objectives') : $plan?->objectives !!}
            </div>
        </x-filament::section>

        <!-- وصف المادة -->
        <x-filament::section>
            <x-slot name="heading">
                <span class="text-lg font-semibold">@lang('ms_lang.subject_description')</span>
            </x-slot>

            <div class="space-y-3">
                <ul class="list-disc list-inside space-y-2 text-sm text-gray-700">
                    {!! $get('short_description') !!}
                </ul>

            </div>
        </x-filament::section>
    </x-filament::grid.column>


</x-filament::grid>
