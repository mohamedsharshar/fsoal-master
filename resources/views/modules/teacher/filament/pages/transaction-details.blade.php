<x-filament-panels::page>
    <div class="space-y-6" dir="rtl">

        {{-- Header Section --}}
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">@lang('ms_lang.transaction_details')</h1>
                {{-- <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    @lang('ms_lang.transaction_details_status', ['status' => __('ms_lang.transaction_status_') . $transaction->status])
                </p> --}}
            </div>
        </div>


        <div class="max-w-4xl mx-auto">
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                <div class="p-8">
                    <div class="space-y-6">

                        {{-- Confirmation Details --}}
                        <div class="divide-y rounded-xl overflow-hidden border border-gray-200">
                            <div class="flex items-center justify-between px-4 py-3">
                                <span class="text-gray-700 font-semibold">@lang('ms_lang.transaction_number')</span>
                                <span class="text-gray-800">#{{ $transaction->number }}</span>
                            </div>
                            <div class="flex items-center justify-between px-4 py-3">
                                <span class="text-gray-700 font-semibold">@lang('ms_lang.process_time')</span>
                                <span
                                    class="text-gray-800">{{ parseDate($transaction->created_at)?->translatedFormat('d M Y - H:i A') }}</span>
                            </div>
                            <div class="flex items-center justify-between px-4 py-3">
                                <span class="text-gray-700 font-semibold">@lang('ms_lang.payment_method')</span>
                                <span class="text-gray-800">{{ $transaction->payment_method }}</span>
                            </div>
                            <div class="flex items-center justify-between px-4 py-3">
                                <span class="text-gray-700 font-semibold">@lang('ms_lang.payout_amount')</span>
                                <span class="text-gray-800">{{ $transaction->amount }} <img
                                        src="{{ asset('uploads/Saudi_Riyal_Symbol-1.png') }}" class="inline"
                                        width="14" height="16" alt=""></span>
                            </div>
                            <div class="flex items-center justify-between px-4 py-3">
                                <span class="text-gray-700 font-semibold">@lang('ms_lang.payout_fees')</span>
                                <span class="text-gray-800">5 <img src="{{ asset('uploads/Saudi_Riyal_Symbol-1.png') }}"
                                        class="inline" width="14" height="16" alt=""></span>
                            </div>
                            <div class="flex items-center justify-between px-4 py-3">
                                <span class="text-gray-700 font-semibold">@lang('ms_lang.payout_status')</span>
                                <span
                                    class="text-gray-800">{{ \App\Models\Transaction::getStatusTranslated($transaction->status) }}</span>
                            </div>
                            <div class="flex items-center justify-between px-4 py-3">
                                <span class="text-gray-700 font-semibold">@lang('ms_lang.final_balance')</span>
                                <span class="text-gray-800">{{ $transaction->old_balance - $transaction->amount }} <img
                                        src="{{ asset('uploads/Saudi_Riyal_Symbol-1.png') }}" class="inline"
                                        width="14" height="16" alt=""></span>
                            </div>
                        </div>

                        {{-- Buttons --}}
                        <div class="flex justify-between gap-3 pt-4">

                            <x-filament::button color="primary" class="flex-1 justify-center" tag="a"
                                href="{{ \Modules\Teacher\Filament\Pages\WalletPage::getUrl() }}">
                                @lang('ms_lang.back_to_wallet')
                            </x-filament::button>

                        </div>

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

        .custom-payout-attributes label[for="data.amount"] span {
            font-size: 24px !important;
            margin-bottom: 20px;
        }
    </style>
@endpush
