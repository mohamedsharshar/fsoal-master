@php
    $question = \App\Models\Question::find($currentQuestionId);
@endphp
{{-- <x-filament-panels::page> --}}

<div
    class="w-full flex flex-col justify-between mx-auto bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
    @if ($questionNumber == 'done')
        <div class="flex items-center justify-center bg-white">
            <div class="bg-white rounded-lg shadow-lg p-8 max-w-md w-full text-center">

                <!-- Success Icon -->
                <div class="flex justify-center mb-6">
                    @if ($results['status'] == 'success')
                        <x-filament::icon alias="panels::topbar.global-search.field" icon="heroicon-m-check-circle"
                            wire:target="search"
                            class="w-20 h-20 text-green-500 rounded-full flex items-center justify-center" />
                    @endif
                    @if ($results['status'] == 'fail')
                        <x-filament::icon alias="panels::topbar.global-search.field" icon="heroicon-m-x-circle"
                            wire:target="search"
                            class="w-20 h-20 text-red-500 rounded-full flex items-center justify-center" />
                    @endif
                </div>

                <!-- Main Title -->
                <h2 class="text-2xl font-bold text-gray-800 mb-3">
                    @lang('ms_lang.new_lesson_in_pocket')
                </h2>

                <!-- Subtitle -->
                <p class="text-gray-600 text-sm mb-8">
                    @lang('ms_lang.each_step_gets_you_closer')
                </p>

                <!-- Stats Section -->
                <div class="grid grid-cols-3 gap-4 mb-8">

                    <!-- Time -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center justify-center mb-2">
                            <svg class="w-6 h-6 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="text-xl font-bold text-gray-800 mr-1">{{ $results['time'] }}</span>
                        </div>
                        <p class="text-xs text-gray-600">@lang('ms_lang.time')</p>
                    </div>


                    <!-- Accuracy -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center justify-center mb-2">
                            <svg class="w-6 h-6 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="text-xl font-bold text-gray-800 mr-1">{{ $results['accurecy'] }}%</span>
                        </div>
                        <p class="text-xs text-gray-600">@lang('ms_lang.accurecy')</p>
                    </div>

                    <!-- Points -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center justify-center mb-2">
                            <svg class="w-6 h-6 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            <span class="text-xl font-bold text-gray-800 mr-1">{{ $results['points'] }}</span>
                        </div>
                        <p class="text-xs text-gray-600">@lang('ms_lang.points')</p>
                    </div>

                </div>

            </div>
        </div>
    @else
        {{-- Progress Header --}}
        <div class="p-4 flex items-center justify-between border-b border-gray-200 dark:border-gray-700">


            {{-- Progress Bar --}}
            <div class="flex items-center w-3/4 mx-auto">

                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                    <div class=" h-3 rounded-full transition-all duration-500"
                        style="width: {{ ($questionNumber / $totalQuestions) * 100 }}%; background: #6e4ec3;">
                    </div>
                </div>

                <div class="text-base font-semibold w-1/12 text-gray-600 dark:text-gray-400 text-center mb-1">
                    {{ $questionNumber }}/{{ $totalQuestions }}
                </div>

            </div>

            {{-- Close Button --}}
            <div>
                <x-filament::modal id="close_quiz" width="3xl">
                    <x-slot name="trigger">
                        <button class="text-gray-500 hover:text-gray-700 dark:text-gray-400">
                            <x-heroicon-o-x-mark class="w-5 h-5" />
                        </button>
                    </x-slot>

                    <div class="flex flex-col items-center text-center p-6">
                        <!-- Red Circle with X Icon -->
                        <div class="w-24 h-24 flex items-center justify-center rounded-full mb-6"
                            style="background: red;">
                            <x-heroicon-o-x-mark class="w-12 h-12 text-white" />
                        </div>

                        <!-- Title -->
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                            @lang('ms_lang.exit_quiz')
                        </h2>

                        <!-- Description -->
                        <p class="text-gray-600 dark:text-gray-300 mb-8">
                            @lang('ms_lang.youre_doing_great_job')
                        </p>

                        <!-- Buttons -->
                        <div class="flex justify-center gap-4">

                            <x-filament::button color="primary" class="bg-purple-600 hover:bg-purple-700"
                                wire:click="submitQuiz">
                                @lang('ms_lang.confirm')
                            </x-filament::button>

                            <x-filament::button color="gray"
                                x-on:click="$dispatch('close-modal', { id: 'close_quiz' })">
                                @lang('ms_lang.cancel')
                            </x-filament::button>

                        </div>
                    </div>

                </x-filament::modal>
            </div>
        </div>

        {{-- Question Section --}}
        <div class="p-8 space-y-4">
            {{-- Context --}}
            <div class="flex w-3/4 justify-between mx-auto mb-3">
                <x-filament::badge color="primary" class="rounded-full w-fit"
                    style="border-radius: 99999px; padding: 0.5rem;">
                    @lang("ms_lang.level_$question->difficulty")
                </x-filament::badge>
                <div class="flex gap-3">
                    <x-filament::modal id="report-question-modal" width="xl">
                        {{-- Trigger --}}
                        <x-slot name="trigger">
                            <x-filament::icon-button icon="heroicon-o-flag" color="black" label="@lang('ms_lang.report_question')" />
                        </x-slot>

                        <x-slot name="header">
                            <div class="flex items-center justify-between w-full">
                                <h2 class="text-lg font-bold">@lang('ms_lang.report_question')</h2>
                            </div>
                        </x-slot>

                        {{-- Modal content --}}
                        <div class="gap-5 text-center flex flex-col items-center justify-between"
                            style="min-height: 20rem;">

                            <div class="w-full text-center flex flex-col items-start justify-center gap-2">
                                {{-- Create group box --}}
                                <div class="gap-3 mb-6 w-full flex flex-col">
                                    <div class="flex items-center justify-start gap-2">
                                        <x-filament::input.checkbox id="report-option-1" class="w-6 h-6"
                                            wire:model.change='report.check' value="reason_1" />
                                        <label class="text-gray-700 text-base" for="report-option-1">الاختيارات غير
                                            صحيحة</label>
                                    </div>
                                    <div class="flex items-center justify-start gap-2">
                                        <x-filament::input.checkbox id="report-option-2" class="w-6 h-6"
                                            wire:model.change='report.check' value="reason_2" />
                                        <label class="text-gray-700 text-base" for="report-option-2">الاختيارات غير
                                            صحيحة</label>
                                    </div>
                                    <div class="flex items-center justify-start gap-2">
                                        <x-filament::input.checkbox id="report-option-3" class="w-6 h-6"
                                            wire:model.change='report.check' value="reason_3" />
                                        <label class="text-gray-700 text-base" for="report-option-3">الاختيارات غير
                                            صحيحة</label>
                                    </div>
                                    <div class="flex items-center justify-start gap-2">
                                        <x-filament::input.checkbox id="report-option-4" class="w-6 h-6"
                                            wire:model.change='report.check' value="reason_4" />
                                        <label class="text-gray-700 text-base" for="report-option-4">الاختيارات غير
                                            صحيحة</label>
                                    </div>
                                    <div class="flex items-center justify-start gap-2">
                                        <x-filament::input.checkbox id="report-option-5" class="w-6 h-6"
                                            wire:model.change='report.check' value="reason_5" />
                                        <label class="text-gray-700 text-base" for="report-option-5">الاختيارات
                                            غير
                                            صحيحة</label>
                                    </div>
                                </div>

                                <!-- Textarea Section -->
                                <div class="mb-6 w-full">
                                    <label class="block text-gray-700 text-base mb-2">
                                        @lang('ms_lang.report_explaination') <span class="text-red-500">*</span>
                                    </label>
                                    <textarea wire:model="report.explaination" placeholder="@lang('ms_lang.report_explaination')" rows="4" required
                                        class="w-full border border-gray-300 rounded-lg focus:ring-2 px-3 py-2 text-right resize-none"></textarea>
                                    @error('report.explaination')
                                        <span class="text-red-600">{{ $message }}</span>
                                    @enderror
                                </div>

                                <style>
                                    .fi-modal {
                                        width: 100%;
                                    }

                                    .fi-modal-window {
                                        min-height: 20rem;
                                    }
                                </style>
                            </div>

                            {{-- Answer button --}}
                            <x-filament::button color="primary" class="w-full" wire:click='reportQuestion'>
                                @lang('ms_lang.report')
                            </x-filament::button>
                        </div>
                    </x-filament::modal>
                    <x-filament::modal id="save-question-modal" width="xl">
                        {{-- Trigger --}}
                        <x-slot name="trigger">
                            <x-filament::icon-button icon="heroicon-o-bookmark" color="black" label="حفظ السؤال" />
                        </x-slot>

                        <x-slot name="header">
                            <div class="flex items-center justify-between w-full">
                                <h2 class="text-lg font-bold">@lang('ms_lang.save_question_in_group')</h2>
                            </div>
                        </x-slot>

                        {{-- Modal content --}}
                        <div class="gap-5 text-center flex flex-col items-center justify-between"
                            style="min-height: 20rem;">

                            <div class="w-full text-center flex flex-col items-center justify-center gap-5">
                                {{-- Create group box --}}
                                <x-filament::modal id="create-question-group-modal" width="xl" class="w-full">
                                    {{-- Trigger --}}
                                    <x-slot name="trigger" class="w-full">
                                        <x-filament::button color="gray" icon="heroicon-o-plus"
                                            class="w-full py-2 text-3xl">
                                            @lang('ms_lang.create_group')
                                        </x-filament::button>
                                    </x-slot>

                                    <x-slot name="header">
                                        <div class="flex items-center justify-between w-full">
                                            <h2 class="text-lg font-bold">@lang('ms_lang.save_question_in_group')</h2>
                                        </div>
                                    </x-slot>

                                    {{-- Modal content --}}
                                    <div class="space-y-5">
                                        {{-- Group Name --}}
                                        <div class="space-y-1">
                                            <label class="block font-medium text-gray-800">
                                                @lang('ms_lang.group_name') <span class="text-red-500">*</span>
                                            </label>
                                            <input type="text" wire:model="group.name"
                                                placeholder="@lang('ms_lang.group_name')" required
                                                class="w-full border border-gray-300 rounded-lg focus:ring-2 px-3 py-2 text-right">
                                            @error('groupData.name')
                                                <span class="text-red-600">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        {{-- Group Description --}}
                                        <div class="space-y-1">
                                            <label class="block font-medium text-gray-800">
                                                @lang('ms_lang.group_description') <span class="text-red-500">*</span>
                                            </label>
                                            <textarea wire:model="group.description" placeholder="@lang('ms_lang.group_description')" rows="4" required
                                                class="w-full border border-gray-300 rounded-lg focus:ring-2 px-3 py-2 text-right resize-none"></textarea>
                                            @error('groupData.description')
                                                <span class="text-red-600">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        {{-- Submit Button --}}
                                        <x-filament::button color="primary" class="w-full"
                                            wire:click='submitQuestionGroup'>
                                            @lang('ms_lang.create')
                                        </x-filament::button>
                                    </div>

                                </x-filament::modal>

                                <style>
                                    .fi-modal {
                                        width: 100%;
                                    }

                                    .fi-modal-window {
                                        min-height: 20rem;
                                    }
                                </style>

                                @php
                                    $questionGroups = \App\Models\QuestionGroup::latest()
                                        ->withCount('questions')
                                        ->where('user_id', Auth::id())
                                        ->get();
                                @endphp

                                @foreach ($questionGroups as $group)
                                    <label for="group_{{ $loop->iteration }}"
                                        class="w-full border block border-gray-200 rounded-lg p-4 cursor-pointer transition-all hover:border-gray-300 hover:bg-gray-50">
                                        <div class="flex items-center justify-between gap-3">
                                            <div class="flex-1 text-right">
                                                <h3 class="text-lg font-bold text-gray-900">
                                                    {{ $group->name }}
                                                </h3>
                                                <p class="text-base font-semibold text-gray-500 mt-1">
                                                    {{ $group->questions_count }} @lang('ms_lang.questions')
                                                </p>
                                            </div>

                                            <div class="flex-shrink-0">
                                                <input type="checkbox" id="group_{{ $loop->iteration }}"
                                                    value="{{ $group->id }}" wire:model.change="selectedGroups"
                                                    class='w-8 h-8 rounded border-gray-300 text-primary-600 focus:ring-primary-600 cursor-pointer' />
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>

                            {{-- Answer button --}}
                            <x-filament::button color="primary" class="w-full" wire:click='attachQuestions'>
                                @lang('ms_lang.save')
                            </x-filament::button>
                        </div>
                    </x-filament::modal>

                </div>
            </div>

            <div class="w-2/3 mx-auto">
                {{-- Question Text --}}
                <h3 class="text-gray-900 dark:text-gray-100 text-lg font-semibold text-center mb-6 leading-relaxed">
                    {{ $question->question_text }}
                </h3>

                {{-- Options --}}
                <div class="space-y-3">
                    @foreach ($question->options as $option)
                        <label
                            class="flex items-center justify-end gap-3 p-4 rounded-lg border cursor-pointer transition-all duration-200
                       @if ($selectedAnswer === $option->id) border-purple-500 bg-purple-50 dark:bg-purple-900/30
                       @else
                           border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/40 @endif">

                            <div class="relative">
                                @if ($question->type == 'mcq')
                                    <x-filament::input.radio wire:model.change='answers' name="answer"
                                        value="{{ $option->id }}"
                                        class="{{ $answers === $option->id ? 'checked' : '' }}" :disabled="$answerIsSubmitted" />
                                @else
                                    <x-filament::input.checkbox wire:model.change='answers' name="answer"
                                        value="{{ $option->id }}"
                                        class="{{ $answers === $option->id ? 'checked' : '' }}" :disabled="$answerIsSubmitted" />
                                @endif

                                @if ($answers === $option->id)
                                    <svg class="absolute top-0 left-0 w-5 h-5 text-white p-1.5" fill="none"
                                        stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                @endif
                            </div>
                            <span
                                class="flex-1 text-right text-gray-800 dark:text-gray-100">{{ $option->option_text }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

    @endif

    {{-- Footer Buttons --}}
    @if ($questionNumber == 'done')

        <div
            class="border-t border-gray-200 dark:border-gray-700 p-4 md:px-32 flex items-center justify-end bg-gray-50 dark:bg-gray-900/40 bottom-0 w-full">
            <div class="flex gap-3">
                <x-filament::button tag="a"
                    href="{{ \Modules\Student\Filament\Resources\QuizAssignmentResource\Pages\ListQuizAssignments::getUrl() }}"
                    color="primary" size="sm" class="px-6">
                    @lang('ms_lang.continue')
                </x-filament::button>
            </div>
        </div>
    @else
        {{-- Footer Buttons --}}
        @if ($isCorrect)
            <div
                class="border-t border-gray-200 {{ $isCorrect == 1 ? 'bg-green-50' : 'bg-red-50' }} dark:border-gray-700 p-4 md:px-32 flex items-center justify-between dark:bg-gray-900/40">
                @if ($isCorrect == 1)
                    <div class="flex items-center gap-2">
                        <span class="text-green-600 font-bold flex items-center gap-1 text-3xl">
                            <x-heroicon-o-check-circle class="w-8 h-8 text-green-600" /> @lang('ms_lang.amazing')!
                        </span>
                    </div>
                @endif
                @if ($isCorrect == 2)
                    <div class="flex items-center gap-2">
                        {{-- <span class="text-red-600 font-semibold">+@lang('ms_lang.point')</span> --}}
                        <span class="text-red-600 font-bold flex items-center gap-1 text-3xl">
                            <x-heroicon-o-x-circle class="w-8 h-8 text-red-600" /> @lang('ms_lang.wrong_answer')!
                        </span>
                    </div>
                @endif
                <div class="flex gap-3">
                    @if ($isCorrect == 1)
                        <span class="text-green-600 font-semibold">+@lang('ms_lang.point')</span>
                    @endif
                    @if ($question->explaination)
                        <x-filament::modal id="answer-explaination-modal" width="xl" alignment="end">
                            {{-- Trigger --}}
                            <x-slot name="trigger">
                                <x-filament::button color="primary" outlined label="@lang('ms_lang.answer')">
                                    @lang('ms_lang.answer')
                                </x-filament::button>
                            </x-slot>

                            <x-slot name="header">
                                <div class="flex items-center justify-between w-full">
                                    <h2 class="text-lg font-bold">@lang('ms_lang.answer')</h2>
                                </div>
                            </x-slot>

                            {{-- Modal content --}}
                            {!! $question->explaination !!}
                        </x-filament::modal>
                    @endif
                    <x-filament::button wire:click="nextQuestion" color="primary" size="sm" class="px-6">
                        @lang('ms_lang.next')
                    </x-filament::button>
                </div>
            </div>
        @else
            <div
                class="border-t border-gray-200 dark:border-gray-700 p-4 md:px-32 flex items-center justify-end bg-gray-50 dark:bg-gray-900/40">
                <div class="flex gap-3">
                    <x-filament::button wire:click="submitAnswer" color="primary" size="sm" class="px-6">
                        @lang('ms_lang.save')
                    </x-filament::button>
                </div>
            </div>
        @endunless
    @endif

    @push('style')
        <style>
            [dir="rtl"] {
                direction: rtl;
                text-align: right;
            }

            .fi-sidebar .fi-topbar {
                display: none !important;
            }
        </style>
    @endpush

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const timeLimit = @json($timeLimit);
            let quizSubmitted = false;

            // Timer countdown
            if (timeLimit && timeLimit > 0) {
                let timeLeft = timeLimit;
                const countdownEl = document.getElementById("countdown");

                function updateTimer() {
                    let minutes = Math.floor(timeLeft / 60);
                    let seconds = timeLeft % 60;
                    countdownEl.textContent =
                        `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

                    // Change color when time is running out
                    if (timeLeft <= 60) {
                        countdownEl.classList.add('text-red-600', 'font-bold');
                    }
                }

                const timer = setInterval(() => {
                    if (timeLeft <= 0) {
                        clearInterval(timer);
                        @this.call('submitQuiz');
                    } else {
                        updateTimer();
                        timeLeft--;
                    }
                }, 1000);

                updateTimer();
            } else if (timeLimit && timeLimit <= 0) {
                @this.call('submitQuiz');
            }

            // Mark quiz as submitted when form is submitted
            document.getElementById('submitQuizBtn')?.addEventListener('click', function() {
                quizSubmitted = true;
            });

            // Optional: Uncomment to prevent tab switching
            // window.addEventListener("beforeunload", function(e) {
            //     if (!quizSubmitted) {
            //         e.preventDefault();
            //         e.returnValue = "⚠️ لا يمكنك مغادرة الاختبار قبل التسليم!";
            //     }
            // });

            // document.addEventListener("visibilitychange", function() {
            //     if (document.hidden && !quizSubmitted) {
            //         alert("⚠️ غير مسموح بتبديل النوافذ أثناء الاختبار!");
            //         @this.call('submitQuiz');
            //     }
            // });
        });
    </script>
</div>

{{-- </x-filament-panels::page> --}}
