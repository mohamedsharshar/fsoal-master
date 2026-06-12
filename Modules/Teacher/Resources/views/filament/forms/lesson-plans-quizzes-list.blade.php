<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <style>
        .fi-modal {
            width: 100%;
        }
    </style>
    <div x-data="{
        state: $wire.$entangle('{{ $getStatePath() }}'),
    }">
        <x-filament::modal width="4xl" class="w-full">

            <x-slot name="trigger" class="w-full">
                <x-filament::button color="primary" class="w-full" outlined>
                    @lang('ms_lang.add_quizzes')
                </x-filament::button>
            </x-slot>

            <div class="flex justify-between w-full gap-2">
                <div x-data="{
                    expanded: true,
                    search: @entangle('search'),
                }" class="w-full">
                    <!-- Header Button -->
                    <button type="button" @click="expanded = !expanded"
                        class="w-full flex justify-between items-center border rounded-lg px-4 py-3 bg-white shadow-sm text-right">
                        <div>
                            <p class="font-semibold text-gray-800" x-text="'{{ __('ms_lang.choose_quiz') }}'">
                            </p>
                        </div>

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5 text-gray-500 transform transition-transform duration-200"
                            :class="expanded ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Expanding Content -->
                    <div x-show="expanded" x-collapse x-transition
                        class="mt-3 border rounded-lg bg-white shadow-sm overflow-hidden">
                        <!-- Search -->
                        <div class="p-3 border-b">
                            <div class="relative">
                                <x-filament::input.wrapper>
                                    <x-filament::input wire:model.live='lessonPlanSearch'
                                        placeholder="{{ __('ms_lang.search_by_name') }}" />
                                </x-filament::input.wrapper>
                            </div>
                        </div>

                        <!-- Options List -->
                        <div class="max-h-64 overflow-y-auto">
                            @foreach ($quizzes as $quiz)
                                <div class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 cursor-pointer border-b">
                                    <div class="flex flex-col text-right w-full">
                                        <span class="font-medium text-gray-900">{{ $quiz->title }}</span>
                                        <span
                                            class="text-sm text-gray-500">{{ parseDate($quiz->created_at)?->translatedFormat('F d, Y') }}</span>
                                    </div>
                                    <input type="radio"
                                        class="h-4 w-4 rounded-full text-primary-600 border-gray-300 focus:ring-primary-500"
                                        value="{{ $quiz->id }}" wire:model.change="{{ $getStatePath() }}"
                                        style="width: 32px; height: 32px;" />
                                </div>
                            @endforeach

                            @if ($quizzes->isEmpty())
                                <div class="text-center py-4 text-gray-500 text-sm">
                                    {{ __('ms_lang.no_quizzes_found') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div>
                    <x-filament::button target="_blank" color="primary" style="text-wrap-mode: nowrap;" outlined
                        tag="a"
                        href="{{ \Modules\Teacher\Filament\Resources\QuizResource\Pages\CreateQuiz::getUrl() }}">
                        @lang('ms_lang.add_new_quiz')
                    </x-filament::button>
                </div>
            </div>

        </x-filament::modal>

        @php
            $selectedQuiz = \App\Models\Quiz::find($get('homework_id'));
        @endphp

        @if ($selectedQuiz)
            <x-filament::section class="p-0 mt-2" compact>
                <div class="flex items-center gap-4">
                    {{-- Lesson Info --}}
                    <div class="flex-1 text-right" dir="rtl">
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-1">
                            {{ $selectedQuiz->title }}
                        </h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ parseDate($selectedQuiz->created_at)?->translatedFormat('F d, Y') }}
                        </p>
                    </div>

                    <div class="flex-shrink-0">
                        <x-filament::button outlined icon="heroicon-o-trash" color="gray" size="lg"
                            class="p-2" wire:click="$set('{{ $getStatePath() }}', null)" labelSrOnly>
                        </x-filament::button>
                    </div>
                </div>
            </x-filament::section>
        @endif

    </div>
</x-dynamic-component>
