<div class="space-y-3">
    <div class="text-right w-full" dir="rtl">
        <h2 class="text-base font-bold text-gray-900 dark:text-white">@lang('ms_lang.added_lessons')</h2>
    </div>

    @php
        $lessons = \App\Models\LessonPlan::whereIn('id', $plans)->get();
    @endphp

    @forelse($lessons as $lesson)
        <x-filament::section class="p-0 ammar" compact>
            <div class="flex items-center gap-4">
                {{-- Lesson Info --}}
                <div class="flex-1 text-right" dir="rtl">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-1">
                        {{ $lesson->title }}
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ parseDate($lesson->created_at)?->translatedFormat('F d, Y') }}
                    </p>
                </div>

                <div class="flex-shrink-0">
                    <x-filament::button outlined icon="heroicon-o-trash" color="gray" size="lg" class="p-2"
                        wire:click="deleteLesson({{ $lesson->id }}, {{ $index }})" labelSrOnly>
                    </x-filament::button>
                </div>
            </div>
        </x-filament::section>
    @empty
    @endforelse
    <style>
        /* RTL Support */
        [dir="rtl"] {
            direction: rtl;
            text-align: right;
        }
    </style>
    <style>
        /* RTL Support */
        [dir="rtl"] {
            direction: rtl;
            text-align: right;
        }
    </style>
</div>
