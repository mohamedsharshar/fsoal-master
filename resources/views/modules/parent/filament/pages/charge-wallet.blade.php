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
        <div class="max-w-4xl mx-auto">
            <div
                class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden">

                {{-- Security Notice Banner --}}

                @if ($step == 0)
                    <div class="text-white py-3 flex items-center justify-center gap-2"
                        style="background: rgba(221, 122, 18, 1);">
                        {{-- <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                clip-rule="evenodd" />
                        </svg> --}}
                        <p class="text-2xl font-medium">
                            @lang('ms_lang.special_offer_charge_500_get_50')
                        </p>
                    </div>
                    <div class="p-8 w-10/12 mx-auto">
                        <form wire:submit="submitAmountForm">
                            {{ $this->amountForm }}

                            <div class="mt-8">
                                <x-filament::button wire:click='submitAmountForm, $set("step", 1)' type="submit"
                                    size="xl" class="w-full" color="primary">
                                    @lang('ms_lang.continue')
                                </x-filament::button>
                            </div>
                        </form>
                    </div>
                @elseif ($step == 1)
                    <div class="p-8 w-10/12 mx-auto">
                        <div class="space-y-4">
                            <label
                                class="flex items-center justify-between border-2 border-gray-200 dark:border-gray-700 rounded-lg p-4 cursor-pointer hover:border-primary-500 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-all has-[:checked]:border-primary-500 has-[:checked]:bg-gray-50 dark:has-[:checked]:bg-gray-700/50">
                                <div class="flex gap-2 justify-start">
                                    <div class="flex items-center gap-4">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg"
                                            alt="Visa" class="w-12 max-h-8">
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/f/fb/Mada_Logo.svg"
                                            alt="mada" class="w-12 max-h-8">
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg"
                                            alt="mastercard" class="w-12 max-h-8">
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/f/fa/American_Express_logo_%282018%29.svg"
                                            alt="american express" class="w-12 max-h-8">
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">

                                    <input type="radio" name="selected_card" value="card"
                                        wire:model='data.payment_method'
                                        class="w-5 h-5 text-primary-600 focus:ring-primary-500 border-gray-300">

                                </div>
                            </label>
                            <label
                                class="flex items-center justify-between border-2 border-gray-200 dark:border-gray-700 rounded-lg p-4 cursor-pointer hover:border-primary-500 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-all has-[:checked]:border-primary-500 has-[:checked]:bg-gray-50 dark:has-[:checked]:bg-gray-700/50">
                                <div class="flex items-center gap-4">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/2/24/Stc_pay.svg"
                                        alt="stc pay" class="w-12 max-h-8">
                                </div>
                                <div class="flex items-center gap-3">

                                    <input type="radio" name="selected_card" value="stc_pay"
                                        wire:model='data.payment_method'
                                        class="w-5 h-5 text-primary-600 focus:ring-primary-500 border-gray-300">

                                </div>
                            </label>
                        </div>

                        {{-- Add New Card Button --}}
                        <div class="mt-6">
                            <x-filament::button color="primary" class="w-full" wire:click="submitPaymentMethod()">
                                @lang('ms_lang.confirm_payment') {{ $data['amount'] }}
                                @if ($data['amount'] >= 500)
                                    + {{ $data['amount'] * 0.1 }} @lang('ms_lang.bonus')
                                @endif
                                <img src="{{ asset('uploads/Saudi_Riyal_Symbol-1-light.png') }}" width="24"
                                    class="inline ms-1">
                            </x-filament::button>
                        </div>
                    </div>
                @elseif ($step == 'choose_card')
                    <div class="p-8 w-10/12 mx-auto">
                        <div class="space-y-4">
                            <label
                                class="flex items-center justify-between border-2 border-gray-200 dark:border-gray-700 rounded-lg p-4 cursor-pointer hover:border-primary-500 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-all has-[:checked]:border-primary-500 has-[:checked]:bg-gray-50 dark:has-[:checked]:bg-gray-700/50">
                                <div class="flex gap-2 justify-start">
                                    <div class="flex items-center gap-4">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/5e/Visa_Inc._logo.svg"
                                            alt="Visa" class="w-12 max-h-8">
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">

                                    <input type="radio" name="selected_card" value="card"
                                        wire:model='data.chosen_payment_method'
                                        class="w-5 h-5 text-primary-600 focus:ring-primary-500 border-gray-300">

                                </div>
                            </label>
                        </div>

                        {{-- Add New Card Button --}}
                        <div class="mt-6">
                            <x-filament::button color="primary" class="w-full" wire:click="submitPaymentForm()">
                                @lang('ms_lang.confirm_payment') {{ $data['amount'] }}
                                @if ($data['amount'] >= 500)
                                    + {{ $data['amount'] * 0.1 }} @lang('ms_lang.bonus')
                                @endif
                                <img src="{{ asset('uploads/Saudi_Riyal_Symbol-1-light.png') }}" width="24"
                                    class="inline ms-1">
                            </x-filament::button>
                            <x-filament::button color="primary" outlined class="w-full" wire:click="$set('step', 'card')">
                                @lang('ms_lang.add_new_card')
                            </x-filament::button>
                        </div>
                    </div>
                @elseif ($step == 'card' || $step == 'stc_pay')
                    <form class="p-8 w-10/12 mx-auto" wire:submit="submitPaymentForm">
                        {{ $this->paymentForm }}

                        {{-- Add New Card Button --}}
                        <div class="mt-6">
                            <x-filament::button color="primary" class="w-full" wire:click='submitPaymentForm'>
                                @lang('ms_lang.confirm_payment') {{ $data['amount'] }}
                                @if ($data['amount'] >= 500)
                                    + {{ $data['amount'] * 0.1 }} @lang('ms_lang.bonus')
                                @endif
                                <img src="{{ asset('uploads/Saudi_Riyal_Symbol-1-light.png') }}" width="24"
                                    class="inline ms-1">
                            </x-filament::button>
                        </div>
                    </form>
                @endif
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
