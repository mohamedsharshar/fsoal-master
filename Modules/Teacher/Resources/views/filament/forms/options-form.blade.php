@php
    $isViewPage ??= false;
    $disabled = $isViewPage ? 'disabled' : false;
@endphp

{{ $this->optionsForm }}

{{-- Add New Option Button --}}
@if (!$isViewPage)
    <div class="flex justify-start mt-4">
        <button type="button" wire:click="addOption()"
            class="inline-flex items-center gap-2 text-lg font-semibold text-gray-900 dark:text-white border-4 border-y-0 border-t-0 border-primary-600 pb-1 hover:text-primary-600 transition">
            <span class="text-2xl leading-none">+</span>
            @lang('ms_lang.add_new_option')
        </button>
    </div>
@endif