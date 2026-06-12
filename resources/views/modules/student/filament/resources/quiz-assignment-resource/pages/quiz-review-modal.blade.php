<div class="space-y-4">
    <h2 class="text-xl font-semibold text-gray-900">{{ $record->quiz->title }}</h2>
    <p class="text-gray-600">{{ $record->quiz->description }}</p>

    @php
        $highestScore = $record->quiz->attempts->max('score');
        $highestAttempt = $record->quiz->attempts->where('score', $highestScore)->sortByDesc('created_at')->first();
        $fields = [
            __('ms_lang.quiz')             => $record->quiz->title,
            __('ms_lang.max_grade')        => $record->quiz->attempts->max('score'),
            __('ms_lang.status')           => ($record->quiz->attempts->max('score') / $record->quiz->total_marks) > 0.5 ? __('ms_lang.pass') : __('ms_lang.fail'),
            __('ms_lang.correct_answers')  => $highestAttempt->answers->where('marks_obtained', '>', 0)->count(),
            __('ms_lang.wrong_answers')    => $highestAttempt->answers->where('marks_obtained', '<=', 0)->count(),
            __('ms_lang.questions')        => $record->quiz->questions()->count(),
            __('ms_lang.duration_minutes') => $record->quiz->duration
                    ? $record->quiz->duration . ' ' . __('ms_lang.minutes')
                    : __('ms_lang.unlimited'),
            __('ms_lang.max_attempts')     => $record->quiz->max_attempts ?? __('ms_lang.unlimited'),
            // Example extra field
            __('ms_lang.max_grade')        => $record->quiz->max_grade ?? '-',
        ];
    @endphp

    <div class="grid grid-cols-2 gap-4">
        @foreach ($fields as $label => $value)
            <div class="flex flex-col">
                <span class="text-sm font-medium text-gray-700">{{ $label }}</span>
                <span class="text-gray-900">{{ $value }}</span>
            </div>
        @endforeach
    </div>
</div>
