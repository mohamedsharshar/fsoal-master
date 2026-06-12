{{-- <x-filament-panels::page> --}}
<div class="p-5">

    <div class="flex justify-between">
        <div class="text-4xl font-semibold">
            @lang('ms_lang.quiz_results'): {{ $quiz->title }}
        </div>
        <x-filament::button color="primary" icon="heroicon-o-arrow-down-tray">
            تحميل بنتائج الاختبار PDF
        </x-filament::button>
    </div>

    <div class="bg-white space-y-6 p-5 my-5">

        <!-- Download PDF Button -->

        <!-- Stats Cards -->
        <x-filament::section>
            <div class="grid grid-cols-3 gap-6 text-center">

                <div class="flex flex-col items-center justify-center">
                    @if ($attempt->status == 'succeeded')
                        <div class="flex items-center gap-2 text-green-600 mb-2">
                            <x-filament::icon icon="heroicon-s-check-circle" class="w-5 h-5" />
                            <span class="font-bold text-2xl">@lang('ms_lang.congrats_good_job')</span>
                        </div>
                    @endif
                    @if ($attempt->status == 'failed')
                        <div class="flex items-center gap-2 text-red-600 mb-2">
                            <x-filament::icon icon="heroicon-s-x-circle" class="w-5 h-5" />
                            <span class="font-bold text-2xl">@lang('ms_lang.failed')</span>
                        </div>
                    @endif
                </div>

                <!-- Student Rate -->
                <div class="border-r border-l border-gray-200 px-6">
                    <div class="text-gray-600 text-sm mb-2">@lang('ms_lang.student_ratio')</div>
                    <div class="text-4xl font-bold">{{ floor(100 * $attempt->score / $quiz->questions->count()) }}%</div>
                </div>

                <!-- Correct Answers -->
                <div>
                    <div class="text-gray-600 text-sm mb-2">@lang('ms_lang.correct_answers_count')</div>
                    <div class="text-4xl font-bold" dir="ltr">
                        {{ $attempt->answers->where('marks_obtained', '>', 0)->count() }}/{{ $quiz->questions->count() }}
                    </div>
                </div>

            </div>
        </x-filament::section>

        <!-- Question 1 - Correct Answer -->
        @foreach ($quizQuestions as $question)
            <x-filament::section>
                <x-slot name="heading">
                    <div class="flex items-center justify-between w-full">
                        <span class="text-lg font-semibold">@lang('ms_lang.question') @lang("ms_lang.the_$loop->iteration")</span>
                        <x-filament::badge color="primary" style="border-radius:999999999px">
                            @lang('ms_lang.level_' . $question['difficulty'])
                        </x-filament::badge>
                    </div>
                </x-slot>

                <div class="space-y-4">
                    <!-- Question Text -->
                    <div class="text-gray-700 leading-relaxed">
                        {{ $question['question_text'] }}
                    </div>

                    <!-- Answer Options -->
                    <div class="space-y-2">
                        @foreach ($question['options'] as $option)
                            <div class="flex items-center justify-between gap-3 p-3 border rounded-lg">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-6 h-6 @if ($option->id == $answers[$question['question_id']]->option_id) bg-purple-500 @else border-2 border-gray-300 @endif rounded-full flex items-center justify-center">
                                    </div>
                                    <span>{{ $option->option_text }}</span>
                                </div>
                                @if ($option->is_correct)
                                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center">
                                        <x-filament::icon icon="heroicon-s-check" class="w-4 h-4 text-white" />
                                    </div>
                                @elseif($option->id == $answers[$question['question_id']]->option_id)
                                    <div class="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center">
                                        <x-filament::icon icon="heroicon-s-x-mark" class="w-4 h-4 text-white" />
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    @if ($question['explaination'])
                        <div class="space-y-3">
                            <h3 class="text-xl font-bold">@lang('ms_lang.correct_answer'):</h3>
                            <div>
                                {!! $question['explaination'] !!}
                            </div>
                        </div>
                    @endif

                </div>
            </x-filament::section>
        @endforeach

    </div>

</div>
{{-- </x-filament-panels::page> --}}
