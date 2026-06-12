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
            <div>
                <x-filament::button class="px-6 py-2 text-white rounded-lg text-sm font-medium transition-colors"
                    style="background: rgba(127, 86, 217, 1); padding: 0.5rem 1rem;"
                    href="{{ \Modules\Parent\Filament\Pages\ChargeWalletPage::getUrl() }}" tag="a">
                    @lang('ms_lang.charge_wallet')
                </x-filament::button>
                <x-filament::button class="px-6 py-2 text-white rounded-lg text-sm font-medium transition-colors"
                    style="background: rgba(127, 86, 217, 1); padding: 0.5rem 1rem;"
                    href="{{ \Modules\Parent\Filament\Pages\PaymentMethodPage::getUrl() }}" tag="a">
                    @lang('ms_lang.payment_methods_management')
                </x-filament::button>
            </div>
        </div>

        {{-- Balance Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- Wallet Balance Card --}}
            <div class="rounded-xl p-6 border border-purple-100 col-span-1" style="background: rgba(239, 234, 250, 1);">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" />
                            </svg>
                            <span
                                class=" font-medium text-gray-700 dark:text-gray-300 text-2xl">@lang('ms_lang.total_balance')</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-5xl font-bold text-gray-900 dark:text-white">{{ $totalBalance }}</span>
                            <span class="text-2xl text-gray-600 dark:text-gray-400"><img
                                    src="{{ asset('uploads/Saudi_Riyal_Symbol-1.png') }}" alt="riyal" width="21"
                                    height="24"></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Points Card --}}
            <div class="rounded-xl p-6 border border-amber-100 col-span-1" style="background: rgba(255, 233, 209, 1);">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-5 h-5 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" />
                            </svg>
                            <span
                                class=" font-medium text-gray-700 dark:text-gray-300 text-2xl">@lang('ms_lang.paid_balance')</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span
                                class="text-5xl font-bold text-gray-900 dark:text-white">{{ $availableBalance }}</span>
                            <span class="text-2xl text-gray-600 dark:text-gray-400"><img
                                    src="{{ asset('uploads/Saudi_Riyal_Symbol-1.png') }}" alt="riyal" width="21"
                                    height="24"></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Points Card --}}
            <div class="rounded-xl p-6 border border-amber-100 col-span-1" style="background: rgba(255, 252, 235, 1);">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center gap-2 mb-2">
                            <svg class="w-5 h-5 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" />
                            </svg>
                            <span
                                class=" font-medium text-gray-700 dark:text-gray-300 text-2xl">@lang('ms_lang.bonus_balance')</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-5xl font-bold text-gray-900 dark:text-white">{{ $bonus ?: 0 }}</span>
                            <span class="text-2xl text-gray-600 dark:text-gray-400"><img
                                    src="{{ asset('uploads/Saudi_Riyal_Symbol-1.png') }}" alt="riyal" width="21"
                                    height="24"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Transactions Section --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">@lang('ms_lang.Transactions')</h2>
                    <button wire:click="exportPdf"
                        class="flex items-center gap-2 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        تحميل PDF
                    </button>
                </div>

                {{-- Custom Tabs --}}
                <div class="flex gap-0 mb-6 rounded-lg p-1" style="background: rgba(227, 240, 240, 1);">

                    <button wire:click="setTab('all')"
                        class="flex-1 px-6 py-3 rounded-lg text-sm font-medium transition-colors {{ $activeTab === 'all' ? 'bg-white dark:bg-gray-800 text-gray-900 dark:text-white shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                        @lang('ms_lang.all')
                    </button>
                    <button wire:click="setTab('completed')"
                        class="flex-1 px-6 py-3 rounded-lg text-sm font-medium transition-colors {{ $activeTab === 'completed' ? 'bg-white dark:bg-gray-800 text-gray-900 dark:text-white shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                        @lang('ms_lang.transaction_status_completed')
                    </button>
                    <button wire:click="setTab('in_progress')"
                        class="flex-1 px-6 py-3 rounded-lg text-sm font-medium transition-colors {{ $activeTab === 'in_progress' ? 'bg-white dark:bg-gray-800 text-gray-900 dark:text-white shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                        @lang('ms_lang.transaction_status_in_progress')
                    </button>
                    <button wire:click="setTab('pending')"
                        class="flex-1 px-6 py-3 rounded-lg text-sm font-medium transition-colors {{ $activeTab === 'pending' ? 'bg-white dark:bg-gray-800 text-gray-900 dark:text-white shadow-sm' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                        @lang('ms_lang.transaction_status_pending')
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4"
                    style="background: rgba(249, 250, 251, 1); padding: 20px;">
                    <div>
                        <label
                            class="block text-base font-medium text-gray-700 dark:text-gray-300 mb-2">@lang('ms_lang.transaction_type')</label>
                        <select wire:model="transactionType"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-sm ps-0">
                            <option value="">@lang('ms_lang.transaction_type')</option>
                            <option value="deposit">إيداع</option>
                            <option value="withdrawal">سحب</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-base font-medium text-gray-700 dark:text-gray-300 mb-2">النطاق
                            الزمني</label>
                        <input type="text" value="12 أكتوبر 2025 - 19 أكتوبر 2025" readonly
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-sm" />
                    </div>
                </div>
            </div>

            {{-- Filament Table --}}
            <div class="filament-custom-table">
                {{ $this->table }}
            </div>
        </div>

        @push('styles')
            <style>
                /* Custom styling for Filament table to match design */
                .filament-custom-table .fi-ta-header {
                    background-color: rgb(249 250 251);
                    border-bottom: 1px solid rgb(229 231 235);
                }

                .filament-custom-table .fi-ta-header-cell {
                    padding: 0.75rem 1.5rem;
                    font-size: 0.75rem;
                    font-weight: 500;
                    color: rgb(107 114 128);
                    text-align: right;
                }

                .filament-custom-table .fi-ta-cell {
                    padding: 1rem 1.5rem;
                    font-size: 0.875rem;
                }

                .filament-custom-table .fi-ta-row:hover {
                    background-color: rgb(249 250 251);
                }

                /* Style filters to match design */
                .filament-custom-table .fi-ta-filters {
                    padding: 1.5rem;
                    background-color: white;
                    border-bottom: 1px solid rgb(229 231 235);
                }

                .filament-custom-table .fi-fo-field-wrp-label {
                    font-weight: 500;
                    color: rgb(17 24 39);
                    margin-bottom: 0.75rem;
                }

                .filament-custom-table .fi-input {
                    padding: 0.75rem 1rem;
                    border: 1px solid rgb(229 231 235);
                    border-radius: 0.5rem;
                    font-size: 0.875rem;
                }

                .filament-custom-table .fi-input:focus {
                    outline: none;
                    ring: 2px;
                    ring-color: rgb(168 85 247);
                    border-color: transparent;
                }

                /* RTL Support */
                [dir="rtl"] .filament-custom-table .fi-ta-header-cell,
                [dir="rtl"] .filament-custom-table .fi-ta-cell {
                    text-align: right;
                }

                /* Badge styling */
                .filament-custom-table .fi-badge {
                    padding: 0.25rem 0.75rem;
                    border-radius: 9999px;
                    font-size: 0.75rem;
                    font-weight: 500;
                }
            </style>
        @endpush

    </div>
</x-filament-panels::page>
