<div class="space-y-4">
    <h2 class="text-lg font-semibold">{{ $record->quiz->title }}</h2>
    <p class="text-gray-600">{{ $record->quiz->description }}</p>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <span class="font-medium">@lang('ms_lang.questions')</span>
            {{ $record->quiz->questions()->count() }}
        </div>
        <div>
            <span class="font-medium">@lang('ms_lang.duration_minutes')</span>
            {{ $record->quiz->duration ?: __('ms_lang.unlimited') }} @lang('ms_lang.minutes')
        </div>
        <div>
            <span class="font-medium">@lang('ms_lang.max_attempts')</span>
            {{ $record->quiz->max_attempts ?? __('ms_lang.unlimited') }}
        </div>
    </div>
</div>
