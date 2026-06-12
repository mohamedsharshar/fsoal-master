<div style="padding: 10px;">
   

    <div class="grid grid-cols-2 gap-4 text-sm text-gray-700">
        <div>
            <strong>@lang('ms_lang.subject'):</strong>
            <span>{{ $record->subject->name ?? '-' }}</span>
        </div>

        <div>
            <strong>@lang('ms_lang.status'):</strong>
            <span>{{ __("ms_lang.$record->status") }}</span>
        </div>

        <div>
            <strong>@lang('ms_lang.start_date'):</strong>
            <span>{{ \Carbon\Carbon::parse($record->class_start_time)->translatedFormat('d F Y') }}</span>
        </div>

        <div>
            <strong>@lang('ms_lang.start_time'):</strong>
            <span>
                {{ \Carbon\Carbon::parse($record->class_start_time)->format('H:i') }}
                -
                {{ \Carbon\Carbon::parse($record->class_start_time)->addMinutes($record->duration_minutes)->format('H:i') }}
            </span>
        </div>

        <div>
            <strong>@lang('ms_lang.student'):</strong>
            <span>{{ $record->student->name ?? '-' }}</span>
        </div>

        <div>
            <strong>@lang('ms_lang.duration'):</strong>
            <span>{{ $record->duration_minutes }} @lang('ms_lang.minutes')</span>
        </div>
    </div>

    @if (!empty($record->description))
        <div class="mt-4">
            <strong>@lang('ms_lang.description'):</strong>
            <p class="mt-1 text-gray-600">{{ $record->description }}</p>
        </div>
    @endif

    @if (!empty($record->meeting_id))
        <div class="mt-4">
            <a href="{{ url('recordings/' . $record->meeting_id) }}" 
               target="_blank"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-500 transition">
                <x-heroicon-o-video-camera class="w-4 h-4 mr-2" />
                @lang('ms_lang.view_recordings')
            </a>
        </div>
    @endif
</div>
