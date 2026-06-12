@php
    $questions = \App\Models\Question::with(['options'])
        ->whereIn('id', $quizQuestions)
        ->orderBy('order')
        ->get();
    if ($sortRandom) {
        shuffle($quizQuestions);
    }
    $stage = \App\Models\Stage::find($get('grade_level_id'));
    $subject = \App\Models\Subject::find($get('subject_id'));
@endphp

<div dir="rtl" class="w-full bg-white">
    <div class="flex flex-col gap-3 mb-4 border border-gray-200 rounded-xl p-6 sm:p-5 shadow-sm justify-start">
        <h2 class="text-lg sm:text-xl font-semibold text-gray-800">
            {{ $get('title') }}
        </h2>

        <div class="flex flex-wrap gap-2 sm:gap-3 justify-start">
            <div
                class="flex items-center gap-1.5 font-bold border border-purple-100 rounded-lg px-3 py-1.5 text-md shadow-md">
                <x-filament::icon icon="heroicon-o-language" class="w-4 h-4 text-purple-600" />
                <span>{{ $stage?->name }}</span>
            </div>

            <div
                class="flex items-center gap-1.5 font-bold border border-purple-100 rounded-lg px-3 py-1.5 text-md shadow-md">
                <x-filament::icon icon="heroicon-o-book-open" class="w-4 h-4 text-purple-600" />
                <span>{{ $subject?->name }}</span>
            </div>

            <div
                class="flex items-center gap-1.5 font-bold border border-purple-100 rounded-lg px-3 py-1.5 text-md shadow-md">
                <x-filament::icon icon="heroicon-o-building-office" class="w-4 h-4 text-purple-600" />
                <span>@lang('ms_lang.attempts') {{ $get('max_attempts') ?? 1 }}</span>
            </div>

            <div
                class="flex items-center gap-1.5 font-bold border border-purple-100 rounded-lg px-3 py-1.5 text-md shadow-md">
                <x-filament::icon icon="heroicon-o-clock" class="w-4 h-4 text-purple-600" />
                <span>@lang('ms_lang.duration'): {{ $get('duration') ?? '---' }} @lang('ms_lang.minute_minutes')</span>
            </div>

            <div
                class="flex items-center gap-1.5 font-bold border border-purple-100 rounded-lg px-3 py-1.5 text-md shadow-md">
                <x-filament::icon icon="heroicon-o-academic-cap" class="w-4 h-4 text-purple-600" />
                <span>@lang('ms_lang.questions_count'): {{ count($quizQuestions ?? []) }}</span>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="mt-4">
        <div class="fi-ta overflow-hidden border border-gray-200 rounded-xl shadow-sm">
            <table class="w-full text-sm text-gray-700">
                <thead class="bg-gray-50 text-black border-b border-gray-200">
                    <tr class="fi-ta-header-row text-center">
                        <th class="px-4 py-3 font-bold">@lang('ms_lang.number')</th>
                        <th class="px-4 py-3 font-bold">@lang('ms_lang.question')</th>
                        <th class="px-4 py-3 font-bold">@lang('ms_lang.type')</th>
                        <th class="px-4 py-3 font-bold">@lang('ms_lang.topic')</th>
                        <th class="px-4 py-3 font-bold">@lang('ms_lang.actions')</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($questions as $index => $question)
                        <tr class="hover:bg-gray-50 transition-colors text-center">
                            <td class="px-4 py-3 font-semibold text-gray-800 font-bold">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-4 py-3 font-bold text-start">
                                {{ $question->question_text }}
                            </td>
                            <td class="px-4 py-3 font-bold">
                                @lang("ms_lang.$question->type")
                            </td>
                            <td class="px-4 py-3 font-bold">
                                {{ $question->topic_id }}
                            </td>
                            <td class="px-4 py-3 font-medium text-green-600 font-bold text-center">
                                <x-filament::icon-button wire:click='removeQuestion({{ $question->id }})' color="black" class="mx-auto" outlined icon="heroicon-o-trash" tooltip="@lang('ms_lang.remove_question')" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-5 text-center text-gray-500">
                                @lang('ms_lang.no_questions_found')
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
