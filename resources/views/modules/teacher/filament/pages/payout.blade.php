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


        <div class="max-w-4xl mx-auto">
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                <div class="p-8">

                    @if ($step == 0)
                        <form wire:submit="submitAmountForm">
                            {{ $this->amountForm }}

                            <div class="mt-8">
                                <x-filament::button wire:click='submitAmountForm, $set("step", 1)' type="submit"
                                    size="xl" class="w-full" color="primary">
                                    @lang('ms_lang.continue')
                                </x-filament::button>
                            </div>
                        </form>
                    @elseif ($step == 1)
                        <div class="flex flex-col gap-10">

                            {{-- Title --}}
                            <h2 class="text-2xl font-bold text-gray-800 text-right">@lang('ms_lang.choose_bank_account')</h2>

                            {{-- Bank Options --}}
                            <div class="space-y-10">
                                @forelse (Auth::user()->bank_accounts as $index => $bank)
                                    <label
                                        class="flex items-center justify-between border rounded-xl px-4 py-3 hover:bg-gray-50 cursor-pointer transition">
                                        <div class="flex flex-col text-right">
                                            <span class="font-semibold text-gray-800 text-base">
                                                @lang('ms_lang.bank_name') {{ $bank->name }}
                                            </span>
                                            <span class="text-base text-gray-500">
                                                @lang('ms_lang.account_number') **** **** **** {{ $bank->account_number }}
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <input type="radio" name="selected_bank" value="{{ $bank->id }}"
                                                class="w-5 h-5 text-primary-600 focus:ring-primary-500"
                                                wire:model="data.selectedBank">
                                        </div>
                                    </label>
                                @empty
                                    <div class="space-y-10 flex flex-col items-center">
                                        <h3 class="text-center w-full text-2xl font-bold">
                                            @lang('ms_lang.no_accounts')
                                        </h3>
                                        <x-filament::modal width="2xl" id="addAccountModal">
                                            <x-slot name="trigger">
                                                <x-filament::button class="mx-auto" icon="heroicon-o-plus">
                                                    @lang('ms_lang.add_account')
                                                </x-filament::button>
                                            </x-slot>

                                            {{-- The form --}}
                                            {{ $this->addAccountForm }}

                                            {{-- Footer Buttons --}}
                                            <x-slot name="footer">
                                                <div class="grid grid-cols-2 gap-3 w-full">

                                                    {{-- Submit Button --}}
                                                    <x-filament::button color="primary" class="w-full"
                                                        wire:click="saveAccount">
                                                        @lang('ms_lang.save')
                                                    </x-filament::button>

                                                    {{-- Cancel Button --}}
                                                    <x-filament::button color="primary" outlined class="w-full"
                                                        x-on:click="$dispatch('close-modal', { id: 'addAccountModal' }); $wire.reset('accountData');">
                                                        @lang('ms_lang.cancel')
                                                    </x-filament::button>
                                                </div>
                                            </x-slot>
                                        </x-filament::modal>
                                    </div>
                                @endforelse
                            </div>

                            {{-- Buttons --}}
                            <div class="flex justify-between gap-3 pt-4">
                                @if (Auth::user()->bank_accounts->isNotEmpty())
                                    <x-filament::button color="primary" class="flex-1 justify-center"
                                        wire:click="$set('step', 2)">
                                        @lang('ms_lang.confirm')
                                    </x-filament::button>
                                @endif

                                <x-filament::button color="primary" outlined
                                    class="flex-1 justify-center text-primary-600 border-primary-400 hover:bg-primary-50"
                                    tag="a" href="{{ \Modules\Teacher\Filament\Pages\WalletPage::getUrl() }}"
                                    {{-- change route as needed --}}>
                                    @lang('ms_lang.cancel')
                                </x-filament::button>
                            </div>

                        </div>
                    @elseif ($step == 2)
                        <div class="space-y-6">

                            {{-- Title --}}
                            <h2 class="text-3xl font-semibold text-center text-gray-800">@lang('ms_lang.payout_confirmation')</h2>

                            {{-- Confirmation Details --}}
                            <div class="divide-y rounded-xl overflow-hidden border border-gray-200">
                                <div class="flex items-center justify-between px-4 py-3">
                                    <span class="text-gray-700 font-semibold">@lang('ms_lang.amount_money')</span>
                                    <span class="text-gray-800">{{ $data['amount'] ?? 0 }} <img
                                            src="{{ asset('uploads/Saudi_Riyal_Symbol-1.png') }}" class="inline"
                                            width="14" height="16" alt=""></span>
                                </div>
                                <div class="flex items-center justify-between px-4 py-3">
                                    <span class="text-gray-700 font-semibold">@lang('ms_lang.payment_method')</span>
                                    <span class="text-gray-800">STC Pay</span>
                                </div>
                                <div class="flex items-center justify-between px-4 py-3">
                                    <span class="text-gray-700 font-semibold">@lang('ms_lang.payout_fees')</span>
                                    <span class="text-gray-800">{{ $data['amount'] * 0.02 }} <img
                                            src="{{ asset('uploads/Saudi_Riyal_Symbol-1.png') }}" class="inline"
                                            width="14" height="16" alt=""></span>
                                </div>
                                <div class="flex items-center justify-between px-4 py-3">
                                    <span class="text-gray-700 font-semibold">@lang('ms_lang.expected_progress_time')</span>
                                    <span class="text-gray-800">2-3 @lang('ms_lang.days')</span>
                                </div>
                            </div>

                            {{-- Buttons --}}
                            <div class="flex justify-between gap-3 pt-4">

                                <x-filament::button color="primary" class="flex-1 justify-center"
                                    wire:click="confirmPayout">
                                    @lang('ms_lang.confirm')
                                </x-filament::button>

                                <x-filament::button color="primary" outlined
                                    class="flex-1 justify-center text-primary-600 border-primary-400 hover:bg-primary-50"
                                    tag="a" href="{{ \Modules\Teacher\Filament\Pages\WalletPage::getUrl() }}"
                                    {{-- change this route as nesadeded --}}>
                                    @lang('ms_lang.cancel')
                                </x-filament::button>
                            </div>

                        </div>
                    @endif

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

        .custom-payout-attributes label[for="data.amount"] span {
            font-size: 24px !important;
            margin-bottom: 20px;
        }
    </style>
@endpush
