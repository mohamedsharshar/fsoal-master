<x-filament-panels::page>
    <div class="space-y-6">
        <!-- Header -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        {{ __('ms_lang.statistics') }}
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">
                        {{ __('ms_lang.overview_of_your_teaching_performance') }}
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('ms_lang.last_updated') }}</p>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ now()->format('Y-m-d H:i') }}</p>
                </div>
            </div>
        </div>

        <!-- Main Statistics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Students -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('ms_lang.total_students') }}</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $totalStudents }}</p>
                    </div>
                </div>
            </div>

            <!-- Active Students -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('ms_lang.active_students') }}</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $activeStudents }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Sessions -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('ms_lang.total_sessions') }}</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $totalSessions }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Earnings -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-yellow-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('ms_lang.total_earnings') }}</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ number_format($totalEarnings, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Secondary Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Sessions Status -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('ms_lang.sessions_status') }}</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('ms_lang.completed') }}</span>
                        <span class="text-sm font-medium text-green-600">{{ $completedSessions }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('ms_lang.upcoming') }}</span>
                        <span class="text-sm font-medium text-blue-600">{{ $upcomingSessions }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('ms_lang.this_month') }}</span>
                        <span class="text-sm font-medium text-purple-600">{{ $sessionsThisMonth }}</span>
                    </div>
                </div>
            </div>

            <!-- Earnings Breakdown -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('ms_lang.earnings_breakdown') }}</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('ms_lang.monthly_earnings') }}</span>
                        <span class="text-sm font-medium text-green-600">{{ number_format($monthlyEarnings, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('ms_lang.pending_payments') }}</span>
                        <span class="text-sm font-medium text-yellow-600">{{ number_format($pendingPayments, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Reviews & Rating -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('ms_lang.reviews_rating') }}</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('ms_lang.average_rating') }}</span>
                        <div class="flex items-center">
                            <span class="text-sm font-medium text-yellow-600">{{ number_format($averageRating, 1) }}</span>
                            <svg class="w-4 h-4 text-yellow-400 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('ms_lang.total_reviews') }}</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $totalReviews }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bookings Status -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('ms_lang.bookings_status') }}</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="text-center">
                    <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ $totalBookings }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('ms_lang.total_bookings') }}</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-semibold text-yellow-600">{{ $pendingBookings }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('ms_lang.pending_bookings') }}</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-semibold text-red-600">{{ $cancelledBookings }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('ms_lang.cancelled_bookings') }}</p>
                </div>
            </div>
        </div>

        <!-- Current Period Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- This Month -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('ms_lang.this_month') }}</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('ms_lang.sessions') }}</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $currentMonthStats['sessions'] }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('ms_lang.earnings') }}</span>
                        <span class="text-sm font-medium text-green-600">{{ number_format($currentMonthStats['earnings'], 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('ms_lang.new_students') }}</span>
                        <span class="text-sm font-medium text-blue-600">{{ $currentMonthStats['new_students'] }}</span>
                    </div>
                </div>
            </div>

            <!-- This Week -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('ms_lang.this_week') }}</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('ms_lang.sessions') }}</span>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $currentWeekStats['sessions'] }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ __('ms_lang.earnings') }}</span>
                        <span class="text-sm font-medium text-green-600">{{ number_format($currentWeekStats['earnings'], 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>
