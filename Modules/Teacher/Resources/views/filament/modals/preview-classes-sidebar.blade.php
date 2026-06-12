<!-- Sidebar -->
@php
    $type ??= 'class';
@endphp
<div class="p-0 text-right ring-none flex flex-col items-start gap-6">
    <div class="flex items-center justify-between">
        <h3 class="text-gray-700 font-semibold text-2xl">@lang('ms_lang.review_list')</h3>
    </div>

    <ul class="space-y-2 text-gray-600 text-base list-disc list-inside">
        <li class="flex justify-start gap-2">
            <x-filament::icon style="color: rgba(122, 87, 217, 1);" class="w-5" icon="{{ $get('title') ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle' }}" color="{{ $get('title') ? 'primary' : 'danger' }}" />
            {{ $get('title') ? __("ms_lang.{$type}_title_done") : __("ms_lang.{$type}_title_failed") }}
        </li>
        <li class="flex justify-start gap-2">
            <x-filament::icon style="color: rgba(122, 87, 217, 1);" class="w-5" icon="{{ $get('subject_id') && $get('curriculum_id') ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle' }}" color="{{ $get('subject_id') && $get('curriculum_id') ? 'primary' : 'danger' }}" />
            {{ $get('subject_id') && $get('curriculum_id') ? __("ms_lang.uploaded_image") : __('ms_lang.uploaded_image_failed') }}
        </li>
        <li class="flex justify-start gap-2">
            <x-filament::icon style="color: rgba(122, 87, 217, 1);" class="w-5" icon="{{ $get('banner_path') ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle' }}" color="{{ $get('banner_path') ? 'primary' : 'danger' }}" />
            {{ $get('banner_path') ? __("ms_lang.selected_level_subject") : __('ms_lang.selected_level_subject_failed') }}
        </li>
    </ul>

    <div class="flex w-full justify-center text-center my-4 gap-2">
        <div class="text-3xl">{{ $get('price_per_student') }}</div>
        <img src="{{ asset('uploads/Saudi_Riyal_Symbol-1.png') }}" alt="riyal" style="max-height: 32px;">
    </div>

</div>
