@php
    $isViewPage ??= false;
    $disabled = $isViewPage ? 'disabled' : false;
@endphp
<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div class="space-y-4">
        <div class="flex items-center gap-3" wire:key="option-{{ $index }}">
            @if ($get('type') == 'multi_choices')
                <x-filament::input.checkbox wire:model.change="options.{{ $index }}.is_correct" value="1" class="w-7 h-7"
                    :disabled="$disabled" />
            @else
                <x-filament::input.radio wire:model.change="options.{{ $index }}.is_correct" class="w-7 h-7"
                    name="is_correct" value="1" :disabled="$disabled" />
            @endif

            @if ($countOptions > 1 && !$isViewPage)
                <x-filament::icon-button icon="heroicon-o-trash" color="black" class="w-8 h-8"
                    wire:click="removeOption({{ $option['id'] ?? 0 }}, {{ $index }})" size="xl" />
            @endif
        </div>
    </div>
</x-dynamic-component>