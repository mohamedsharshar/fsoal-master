<div class="p-6 bg-white rounded-xl shadow-sm border flex flex-col gap-5">

    {{-- Profile --}}
    <div class="flex items-start gap-4">
        <img src="{{ img_chk_exist($record->img) }}" class="w-24 h-24 rounded-lg object-cover" alt="Teacher photo">

        <div class="flex flex-col gap-1">
            <h2 class="font-bold text-xl">{{ $record->name ?? '' }} - {{ $record->seniority ? $record->seniority->display_name[App::getLocale()] : __('ms_lang.Unknown_seniority') }}</h2>
            <p class="text-gray-500 text-sm">{{ count($record->uniqueLearners) ?? '0' }}
                {{ app()->getLocale() == 'ar' ? 'طالب' : 'learner' }}
                • {{ $record->classes->count() ?? '0' }}
                {{ app()->getLocale() == 'ar' ? 'الجلسات' : 'lessons' }}
                • @lang('ms_lang.courses'):
                {{ $record->courses->count() }}
            </p>
            <div class="flex items-center gap-1 font-medium">
                ⭐ {{ $record->user_average_rating ?? '0' }}
                ({{ $record->user_rating_count ?? '0' }})
                <span class="text-gray-500 text-sm">({{ $reviews ?? 2 }})</span>
            </div>
        </div>
    </div>

    {{-- Teaches --}}
    @if ($record->subjects->count() > 0)
        <div class="text-gray-700 leading-relaxed text-sm">
            {{-- <span class="font-semibold">يعلّم:</span> --}}
            <p>
                <strong>
                    {{ app()->getLocale() == 'ar' ? 'يعلم:' : 'Teaches:' }}
                </strong>

                @php
                    foreach ($record->subjects as $subject) {
                        echo $subject->name . ', ';
                    }
                @endphp
            </p>
        </div>
    @endif

    {{-- Speaks --}}
    @if ($record->langs->count() > 0)
        <div class="text-gray-700 leading-relaxed text-sm">
            {{-- <span class="font-semibold">يتحدث:</span> --}}
            <p>
                <strong>
                    {{ app()->getLocale() == 'ar' ? 'يتحدث:' : 'Talks:' }}
                </strong>
                @php
                    foreach ($record->langs as $lang) {
                        echo $lang->name . '-' . $lang->lang . ', ';
                    }

                @endphp
            </p>
        </div>
    @endif

    {{-- Bio --}}
    @if (isset($record->bio))
        <div class="text-gray-700 leading-relaxed text-sm">
            {{-- <span class="font-semibold">عن:</span> --}}
            <p>
                <strong>
                    {{ app()->getLocale() == 'ar' ? 'عن:' : 'About:' }}
                </strong>
                {!! $record->bio ?? '' !!}
            </p>
        </div>
    @endif

</div>