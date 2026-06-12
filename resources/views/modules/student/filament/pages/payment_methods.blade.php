<x-filament-panels::page>
    <div class="space-y-6" dir="rtl">

        {{-- Header Section --}}
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">@lang('ms_lang.my_wallet')</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    @lang('ms_lang.you_can_follow_thru_wallet')
                </p>
            </div>
        </div>

        {{-- Payment Cards Section --}}
        <div class="max-w-5xl mx-auto">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">

                {{-- Security Notice Banner --}}
                <div class="text-white py-3 flex items-center justify-center gap-2" style="background: rgba(0, 166, 41, 1);">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                            clip-rule="evenodd" />
                    </svg>
                    <p class="text-2xl font-medium">
                        @lang('ms_lang.your_data_is_encrypted')
                    </p>
                </div>

                <div class="p-8 w-10/12 mx-auto">
                    <div class="space-y-4">
                        <label
                            class="flex items-center justify-between border-2 border-gray-200 dark:border-gray-700 rounded-lg p-4 cursor-pointer hover:border-primary-500 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-all has-[:checked]:border-primary-500 has-[:checked]:bg-gray-50 dark:has-[:checked]:bg-gray-700/50">
                            <div class="flex items-center gap-4">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg"
                                    alt="Visa" class="w-10 max-h-10">
                                <div class="text-right">
                                    <div class="font-semibold text-gray-800 dark:text-gray-200">بطاقة ائتمان/خصم</div>
                                    <div class="text-gray-500 dark:text-gray-400">رقم البطاقة : 7464 **** **** ****
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">

                                <x-filament::icon-button icon="heroicon-o-trash" color="balck" size="lg"
                                    tag="button" type="button" onclick="event.preventDefault();" />

                                <input type="radio" name="selected_card" value="2"
                                    class="w-5 h-5 text-primary-600 focus:ring-primary-500 border-gray-300">
                                    
                            </div>
                        </label>
                    </div>

                    {{-- Add New Card Button --}}
                    <div class="mt-6">
                        <x-filament::modal width="2xl" id="addCardModal">
                            <x-slot name="trigger">
                                <x-filament::button color="primary" class="w-full">
                                    @lang('ms_lang.add_new_card')
                                </x-filament::button>
                            </x-slot>

                            {{-- Add card form would go here --}}
                            <div class="p-6">
                                <h3 class="text-lg font-semibold mb-4">@lang('ms_lang.add_new_card')</h3>
                                {{-- Form fields --}}
                            </div>

                            <x-slot name="footer">
                                <div class="grid grid-cols-2 gap-3 w-full">
                                    <x-filament::button color="primary" class="w-full">
                                        @lang('ms_lang.save')
                                    </x-filament::button>
                                    <x-filament::button color="primary" outlined class="w-full"
                                        x-on:click="$dispatch('close-modal', { id: 'addCardModal' })">
                                        @lang('ms_lang.cancel')
                                    </x-filament::button>
                                </div>
                            </x-slot>
                        </x-filament::modal>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-filament-panels::page>

@push('styles')
    <style>
        .custom-payout-attributes * {
            font-size: 20px;
            font-weight: 700;
        }

        .custom-payout-attributes input {
            padding: 16px;
        }

        .custom-payout-attributes label[for="data.amount"] span {
            font-size: 24px !important;
            margin-bottom: 20px;
        }

        .fi-modal {
            width: 100%;
        }
    </style>
@endpush
