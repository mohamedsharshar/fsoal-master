<div class="p-6">
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
            {{ __('ms_lang.lesson_plan_versions') }}
        </h2>
        <p class="text-sm text-gray-600 dark:text-gray-400">
            {{ __('ms_lang.manage_lesson_plan_versions_description') }}
        </p>
    </div>

    @if($versions->count() > 0)
        <div class="space-y-4">
            <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-sm font-medium text-green-900 dark:text-green-100">
                                {{ __('ms_lang.current_version') }} (v{{ $current->version }})
                            </h3>
                            <p class="text-sm text-green-700 dark:text-green-300">
                                @if(is_array($current->title))
                                    {{ app()->getLocale() === 'ar' ? ($current->title['ar'] ?? $current->title['en']) : ($current->title['en'] ?? $current->title['ar']) }}
                                @else
                                    {{ $current->title }}
                                @endif
                            </p>
                            <p class="text-xs text-green-600 dark:text-green-400">
                                {{ __('ms_lang.last_updated') }}: {{ $current->updated_at->format('Y-m-d H:i') }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100">
                            {{ __('ms_lang.current') }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg">
                <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-sm font-medium text-gray-900 dark:text-white">
                        {{ __('ms_lang.version_history') }}
                    </h3>
                </div>
                <div class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($versions as $version)
                        <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 bg-gray-100 dark:bg-gray-600 rounded-full flex items-center justify-center">
                                            <span class="text-xs font-medium text-gray-600 dark:text-gray-300">
                                                v{{ $version->version }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                            @if(is_array($version->title))
                                                {{ app()->getLocale() === 'ar' ? ($version->title['ar'] ?? $version->title['en']) : ($version->title['en'] ?? $version->title['ar']) }}
                                            @else
                                                {{ $version->title }}
                                            @endif
                                        </p>
                                        <div class="flex items-center space-x-4 mt-1">
                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ $version->created_at->format('Y-m-d H:i') }}
                                            </p>
                                            @if($version->createdBy)
                                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                                    {{ __('ms_lang.created_by') }}: {{ $version->createdBy->name }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="version-{{ $version->id }}" class="hidden mt-4 pt-4 border-t border-gray-100 dark:border-gray-600">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                    <div>
                                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">{{ __('ms_lang.objectives') }}</h4>
                                        <div class="text-gray-600 dark:text-gray-400 bg-gray-50 dark:bg-gray-700 p-3 rounded max-h-32 overflow-y-auto">
                                            @if(is_array($version->data) && isset($version->data['objectives']))
                                                @if(is_array($version->data['objectives']))
                                                    {!! app()->getLocale() === 'ar' ? ($version->data['objectives']['ar'] ?? $version->data['objectives']['en'] ?? '') : ($version->data['objectives']['en'] ?? $version->data['objectives']['ar'] ?? '') !!}
                                                @else
                                                    {!! $version->data['objectives'] ?? '' !!}
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                    <div>
                                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">{{ __('ms_lang.materials') }}</h4>
                                        <div class="text-gray-600 dark:text-gray-400 bg-gray-50 dark:bg-gray-700 p-3 rounded max-h-32 overflow-y-auto">
                                            @if(is_array($version->data) && isset($version->data['materials']))
                                                @if(is_array($version->data['materials']))
                                                    {!! app()->getLocale() === 'ar' ? ($version->data['materials']['ar'] ?? $version->data['materials']['en'] ?? '') : ($version->data['materials']['en'] ?? $version->data['materials']['ar'] ?? '') !!}
                                                @else
                                                    {!! $version->data['materials'] ?? '' !!}
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @if(is_array($version->data) && isset($version->data['activities']) && is_array($version->data['activities']))
                                    <div class="mt-4">
                                        <h4 class="font-medium text-gray-900 dark:text-white mb-2">{{ __('ms_lang.activities') }}</h4>
                                        <div class="space-y-2">
                                            @foreach($version->data['activities'] as $index => $activity)
                                                <div class="bg-gray-50 dark:bg-gray-700 p-3 rounded">
                                                    <div class="flex items-center justify-between mb-1">
                                                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">
                                                            {{ __('ms_lang.activity') }} {{ $index + 1 }}
                                                        </span>
                                                        @if(isset($activity['duration']))
                                                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                                                {{ $activity['duration'] }} {{ __('ms_lang.minutes') }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <h5 class="font-medium text-gray-800 dark:text-gray-200">
                                                        @if(isset($activity['title']) && is_array($activity['title']))
                                                            {{ app()->getLocale() === 'ar' ? ($activity['title']['ar'] ?? $activity['title']['en'] ?? '') : ($activity['title']['en'] ?? $activity['title']['ar'] ?? '') }}
                                                        @elseif(isset($activity['title']))
                                                            {{ $activity['title'] }}
                                                        @endif
                                                    </h5>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">
                {{ __('ms_lang.no_versions_found') }}
            </h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                {{ __('ms_lang.no_versions_description') }}
            </p>
        </div>
    @endif
</div>
