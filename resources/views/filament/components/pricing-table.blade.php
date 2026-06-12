<x-filament-panels::page>
    <div class="space-y-6">
        {{ $this->table }}

        <div class="flex justify-center items-center py-6">
            <x-filament::button
                wire:click="triggerSaveConfirmation"
                size="xl"
                color="primary"
                class="w-full max-w-4xl"
                icon="heroicon-o-check"
                wire:loading.attr="disabled"
                :disabled="count($pendingPrices) === 0"
            >
                {{ __('ms_lang.save') }}
            </x-filament::button>
        </div>
    </div>

    <style>
        .fi-ta-text-input input {
            text-align: center !important;
        }

        .fi-ta-cell {
            text-align: center;
            vertical-align: middle;
        }

        .save-button-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        [dir="rtl"] .fi-ta-text-input input {
            text-align: center !important;
        }
    </style>
</x-filament-panels::page>
