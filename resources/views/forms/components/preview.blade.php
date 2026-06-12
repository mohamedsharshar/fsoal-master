<x-filament::card>
    <h2 class="text-lg font-bold mb-4">Preview</h2>

    <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
        <div class="flex flex-col">
            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">@lang('ms_lang.title_en')</dt>
            <dd class="text-sm text-gray-900 dark:text-gray-100">
                {{ $getState()['title.en'] ?? '—' }}
            </dd>
        </div>

        <div class="flex flex-col">
            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">@lang('ms_lang.title_ar')</dt>
            <dd class="text-sm text-gray-900 dark:text-gray-100">
                {{ $getState()['title.ar'] ?? '—' }}
            </dd>
        </div>

        <div class="flex flex-col">
            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">@lang('ms_lang.duration')</dt>
            <dd class="text-sm text-gray-900 dark:text-gray-100">
                {{ $getState()['duration_minutes'] ?? '—' }}
            </dd>
        </div>

        <div class="flex flex-col">
            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">@lang('ms_lang.capacity')</dt>
            <dd class="text-sm text-gray-900 dark:text-gray-100">
                {{ $getState()['capacity'] ?? '—' }}
            </dd>
        </div>

        <div class="flex flex-col">
            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">@lang('ms_lang.language')</dt>
            <dd class="text-sm text-gray-900 dark:text-gray-100">
                {{ $getState()['language'] ?? '—' }}
            </dd>
        </div>

        <div class="col-span-1 md:col-span-2">
            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">@lang('ms_lang.banner')</dt>
            <dd>
                {{-- @dd($getState()['banner_path']) --}}
                @php
                    $bannerPath = $getState()['banner_path'] ?? null;
                @endphp

                @if (!empty($bannerPath))
                    @php
                        $imageUrl = null;

                        if (is_array($bannerPath)) {
                            $firstFile = collect($bannerPath)->first();

                            if ($firstFile instanceof \Illuminate\Http\UploadedFile) {
                                $imageUrl = $firstFile->temporaryUrl();
                            } elseif (is_string($firstFile)) {
                                $imageUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($firstFile);
                            }
                        } elseif (is_string($bannerPath)) {
                            $imageUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($bannerPath);
                        }

                        $record = $getRecord();
                        if (!$imageUrl && $record && $record->banner_path) {
                            $imageUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($record->banner_path);
                        }
                    @endphp

                    @if ($imageUrl)
                        <div class="h-40 bg-gray-100 rounded-md overflow-hidden">
                            <img src="{{ $imageUrl }}" alt="Class Banner"
                                class="w-full h-full object-cover rounded-md"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="h-40 bg-gray-100 rounded-md flex items-center justify-center"
                                style="display: none;">
                                <span class="text-gray-400">{{ __('ms_lang.error_loading_image') }}</span>
                            </div>
                        </div>
                    @else
                        <div class="h-40 bg-gray-100 rounded-md flex items-center justify-center">
                            <span class="text-gray-400">{{ __('ms_lang.error_loading_image') }}</span>
                        </div>
                    @endif
                @else
                    <div class="h-40 bg-gray-100 rounded-md flex items-center justify-center">
                        <span class="text-gray-400">{{ __('ms_lang.no_banner_uploaded') }}</span>
                    </div>
                @endif
            </dd>
        </div>
    </dl>
</x-filament::card>
