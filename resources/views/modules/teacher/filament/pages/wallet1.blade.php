<x-filament-panels::page>
    <div class="space-y-6" dir="rtl">

        {{-- Header Section --}}
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">@lang('ms_lang.my_wallet')</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    يمكنك متابعة كل عمليات الإيداع أو السحب من خلال محفظتك.
                </p>
            </div>
            <button
                class="px-6 py-2 text-white rounded-lg text-sm font-medium transition-colors" style="background: rgba(127, 86, 217, 1)">
                @lang('ms_lang.request_payout')
            </button>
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
                            <span
                                class="text-5xl font-bold text-gray-900 dark:text-white">{{ $totalBalance }}</span>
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
                                class=" font-medium text-gray-700 dark:text-gray-300 text-2xl">@lang('ms_lang.available_balance')</span>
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
                                class=" font-medium text-gray-700 dark:text-gray-300 text-2xl">@lang('ms_lang.payouting_balance')</span>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span
                                class="text-5xl font-bold text-gray-900 dark:text-white">{{ $payoutBalance }}</span>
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
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">@lang('ms_lang.Transactions')</h2>
                    <button wire:click="exportPdf"
                        class="flex items-center gap-2 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        تحميل PDF
                    </button>
                </div>

                {{-- Tabs --}}
                <div class="flex gap-2 mb-6">
                    <button wire:click="setTab('all')"
                        class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ $activeTab === 'all' ? 'bg-purple-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}">
                        الكل
                    </button>
                    <button wire:click="setTab('subscription')"
                        class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ $activeTab === 'subscription' ? 'bg-purple-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}">
                        مكتبة
                    </button>
                    <button wire:click="setTab('journeys')"
                        class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ $activeTab === 'journeys' ? 'bg-purple-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}">
                        جارى العلاج
                    </button>
                    <button wire:click="setTab('pending')"
                        class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ $activeTab === 'pending' ? 'bg-purple-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}">
                        قيد الانتظار
                    </button>
                </div>

                {{-- Filters --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">نوع
                                المعاملة</label>
                            <select wire:model="transactionType"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-sm">
                                <option value="">شحن</option>
                                <option value="deposit">إيداع</option>
                                <option value="withdrawal">سحب</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">النطاق
                                الزمني</label>
                            <input type="text" value="12 أكتوبر 2025 - 19 أكتوبر 2025" readonly
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-sm" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">البحث عن
                                معاملة</label>
                            <input type="text" wire:model.debounce.500ms="searchTerm" placeholder="Search for order"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 text-sm" />
                        </div>
                    </div>
            </div>

            {{-- Empty State --}}
            <div>
                {{ $this->table }}
            </div>

        </div>

    </div>
</x-filament-panels::page>
