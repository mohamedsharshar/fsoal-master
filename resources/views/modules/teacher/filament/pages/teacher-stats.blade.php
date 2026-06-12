<x-filament-panels::page>
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                    لوحة التحكم
                </h1>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                    حياك الله {{ Auth::user()->name }}، يومك مبارك إن شاء الله
                </p>
            </div>
            <div class="text-left">
                <p class="text-sm text-gray-500 dark:text-gray-400">آخر تحديث</p>
                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ now()->format('Y-m-d H:i') }}</p>
            </div>
        </div>

        <!-- Top Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Weekly Attendance Card -->
            <x-filament::card class="hover:shadow-lg transition-shadow duration-300">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-600 dark:text-gray-400">نسبة الحضور الأسبوعي</span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <div class="flex-1">
                            <div class="text-4xl font-bold text-gray-900 dark:text-white">
                                {{ number_format(($completedSessions / max($totalSessions, 1)) * 100, 0) }}%
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                                <div>
                                    مقارنة بالأسبوع الماضي
                                </div>
                                <div>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $attendancePercentageChange >= 0 ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                {{ $attendancePercentageChange >= 0 ? '↑' : '↓' }} {{ number_format(abs($attendancePercentageChange), 1) }}%
                            </span>
                        </div>
                    </div>
                    <div class="pt-2 border-t border-gray-100 dark:border-gray-700">
                        <span class="text-xs text-gray-500 dark:text-gray-400">الأسبوع الحالي</span>
                    </div>
                </div>
            </x-filament::card>

            <!-- Today's Sessions Card -->
            <x-filament::card class="hover:shadow-lg transition-shadow duration-300">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-600 dark:text-gray-400">عدد الاشتراكات الشهرية</span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <div class="flex-1">
                            <div class="text-4xl font-bold text-gray-900 dark:text-white">
                                {{ $sessionsThisMonth }}
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                                اشتراك هذا الشهر
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $dailySessionsPercentageChange >= 0 ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                {{ $dailySessionsPercentageChange >= 0 ? '↑' : '↓' }} {{ number_format(abs($dailySessionsPercentageChange), 1) }}%
                            </span>
                        </div>
                    </div>
                    <div class="pt-2 border-t border-gray-100 dark:border-gray-700">
                        <span class="text-xs text-gray-500 dark:text-gray-400">مقارنة بالشهر الماضي</span>
                    </div>
                </div>
            </x-filament::card>

            <!-- Active Students Card -->
            <x-filament::card class="hover:shadow-lg transition-shadow duration-300">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-600 dark:text-gray-400">الطلاب النشطون</span>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <div class="flex-1">
                            <div class="text-4xl font-bold text-gray-900 dark:text-white">
                                {{ $activeStudents }}
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                                طالب نشط
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $privateSessionsPercentageChange >= 0 ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                {{ $privateSessionsPercentageChange >= 0 ? '↑' : '↓' }} {{ number_format(abs($privateSessionsPercentageChange), 1) }}%
                            </span>
                        </div>
                    </div>
                    <div class="pt-2 border-t border-gray-100 dark:border-gray-700">
                        <span class="text-xs text-gray-500 dark:text-gray-400">مقارنة بالشهر الماضي</span>
                    </div>
                </div>
            </x-filament::card>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Right Sidebar Cards -->
            <div class="space-y-6">
                <!-- Current Month Card -->
                <x-filament::card>
                    <div class="text-center py-4">
                        <div class="text-sm text-gray-600 dark:text-gray-400 mb-2">الأداء الشهري</div>
                        <div class="text-lg font-semibold text-gray-900 dark:text-white">
                            شهر {{ now()->locale('ar')->translatedFormat('F Y') }}
                        </div>
                    </div>
                </x-filament::card>

                <!-- Monthly Earnings Card -->
                <x-filament::card>
                    <div class="space-y-3">
                        <div class="text-sm font-medium text-gray-600 dark:text-gray-400">الربح الشهري</div>
                        <div class="flex items-baseline justify-between">
                            <div class="flex-1">
                                <div class="text-2xl font-bold text-gray-900 dark:text-white">
                                    SAR {{ number_format($monthlyEarnings, 2) }}
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    الربح هذا الشهر
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $monthlyEarningsPercentageChange >= 0 ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                {{ $monthlyEarningsPercentageChange >= 0 ? '↑' : '↓' }} {{ number_format(abs($monthlyEarningsPercentageChange), 1) }}%
                            </span>
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            الإجمالي: SAR {{ number_format($totalEarnings, 2) }}
                        </div>
                    </div>
                </x-filament::card>

                <!-- Available Earnings Card -->
                <x-filament::card>
                    <div class="space-y-3">
                        <div class="text-sm font-medium text-gray-600 dark:text-gray-400">الأرباح المتاحة</div>
                        <div class="flex items-baseline justify-between">
                            <div class="flex-1">
                                <div class="text-2xl font-bold text-gray-900 dark:text-white">
                                    SAR {{ number_format($pendingPayments, 2) }}
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    الأرباح المتاحة للسحب
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $availableEarningsPercentageChange >= 0 ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                {{ $availableEarningsPercentageChange >= 0 ? '↑' : '↓' }} {{ number_format(abs($availableEarningsPercentageChange), 1) }}%
                            </span>
                        </div>
                    </div>
                </x-filament::card>

                <!-- Total Students Card -->
                <x-filament::card>
                    <div class="space-y-3">
                        <div class="text-sm font-medium text-gray-600 dark:text-gray-400">عدد الطلاب</div>
                        <div class="flex items-baseline justify-between">
                            <div class="flex-1">
                                <div class="text-2xl font-bold text-gray-900 dark:text-white">
                                    {{ $totalStudents }}
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    إجمالي الطلاب
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $totalStudentsPercentageChange >= 0 ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                {{ $totalStudentsPercentageChange >= 0 ? '↑' : '↓' }} {{ number_format(abs($totalStudentsPercentageChange), 1) }}%
                            </span>
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">
                            {{ $newStudentsThisMonth }} طالب جديد هذا الشهر
                        </div>
                    </div>
                </x-filament::card>

                <!-- Session Types Donut Chart Card -->
                <x-filament::card>
                    <div class="space-y-4">
                        <h3 class="text-sm font-medium text-gray-600 dark:text-gray-400">حالة الاشتراكات</h3>

                        <!-- Donut Chart -->
                        <div class="flex items-center justify-center py-6">
                            <div class="relative w-56 h-56">
                                <canvas id="subscriptionsChart"></canvas>
                            </div>
                        </div>

                        <!-- Legend -->
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">الاشتراكات المؤكدة</span>
                                </div>
                                <span class="text-sm font-semibold text-gray-900 dark:text-white">
                                    {{ $totalSessions > 0 ? number_format(($completedSessions / $totalSessions) * 100, 0) : 0 }}%
                                    <span class="text-xs text-gray-500">({{ $completedSessions }})</span>
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">الاشتراكات القادمة</span>
                                </div>
                                <span class="text-sm font-semibold text-gray-900 dark:text-white">
                                    {{ $totalSessions > 0 ? number_format(($upcomingSessions / $totalSessions) * 100, 0) : 0 }}%
                                    <span class="text-xs text-gray-500">({{ $upcomingSessions }})</span>
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">الاشتراكات الملغاة</span>
                                </div>
                                <span class="text-sm font-semibold text-gray-900 dark:text-white">
                                    {{ $totalSessions > 0 ? number_format(($cancelledBookings / $totalSessions) * 100, 0) : 0 }}%
                                    <span class="text-xs text-gray-500">({{ $cancelledBookings }})</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </x-filament::card>
            </div>

            <!-- Performance Chart - 2 columns -->
            <div class="lg:col-span-2 space-y-6">
                <x-filament::card>
                    <div class="space-y-6">
                        <!-- Chart Header -->
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">الأداء الأسبوعي</h3>
                            <div class="flex items-center gap-6">
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full bg-purple-500"></div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">الاشتراكات الكلية</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full bg-blue-500"></div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">الاشتراكات المؤكدة</span>
                                </div>
                            </div>
                        </div>

                        <!-- Chart Canvas -->
                        <div class="relative h-72">
                            <canvas id="performanceChart"></canvas>
                        </div>

                    </div>
                </x-filament::card>

                <!-- Today's Sessions Section -->
                <x-filament::card>
                    <div class="space-y-6">
                        <!-- Section Header -->
                        <div class="flex items-center justify-between pb-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">المجموعات القادمة</h3>
                            <span class="text-sm text-gray-600 dark:text-gray-400">
                                {{ now()->locale('ar')->translatedFormat('l - j F Y') }}
                            </span>
                        </div>

                        <!-- Sessions List -->
                        <div class="space-y-4">
                            @if ($upcomingSessionsList->take(4))
                                
                            
                            @forelse($upcomingSessionsList->take(4) as $index => $session)
                            <div class="flex items-center justify-between p-5 bg-gray-50 dark:bg-gray-800/50 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-200">
                                <!-- Left Side: Student Info -->
                                <div class="flex items-center gap-4 flex-1">
                                    <!-- Student Avatar -->
                                    <div class="flex-shrink-0">
                                        @if($session->student_avatar)
                                            <img src="{{ $session->student_avatar }}"
                                                 alt="{{ $session->student_name }}"
                                                 class="w-12 h-12 rounded-full object-cover ring-2 ring-white dark:ring-gray-700">
                                        @else
                                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-purple-400 to-blue-500 flex items-center justify-center ring-2 ring-white dark:ring-gray-700">
                                                <span class="text-lg font-bold text-white">
                                                    {{ substr($session->student_name ?? 'طالب', 0, 1) }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Session Details -->
                                    <div class="flex-1">
                                        <div class="font-semibold text-gray-900 dark:text-white mb-1">
                                            {{ $session->group_title ?? 'مجموعة دراسية' }}
                                        </div>
                                        <div class="flex items-center gap-3 text-sm text-gray-600 dark:text-gray-400">
                                            @if(@$session->academic_year_name)
                                                <span>{{ @$session->academic_year_name }}</span>
                                                <span class="text-gray-400">•</span>
                                            @endif
                                            <span>الطالب: {{ $session->student_name }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Side: Time and Actions -->
                                <div class="flex items-center gap-4">
                                    <!-- Time -->
                                    <div class="text-left">
                                        <div class="text-sm font-semibold text-gray-900 dark:text-white">
                                            {{ \Carbon\Carbon::parse($session->booking_date)->format('d/m/Y') }}
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ \Carbon\Carbon::parse($session->booking_date)->format('H:i') }}
                                            @if(@$session->end_date)
                                                - {{ \Carbon\Carbon::parse(@$session->end_date)->format('H:i') }}
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Tags -->
                                    <div class="flex gap-2">
                                        @if(@$session->subject_name)
                                            <span class="px-3 py-1.5 text-xs font-medium rounded-full bg-blue-100 text-blue-700 dark:bg-blue-900/50 dark:text-blue-300">
                                                {{ @$session->subject_name }}
                                            </span>
                                        @endif
                                        <span class="px-3 py-1.5 text-xs font-medium rounded-full bg-purple-100 text-purple-700 dark:bg-purple-900/50 dark:text-purple-300">
                                            مجموعة
                                        </span>
                                    </div>

                                    <!-- Status Badge -->
                                    @if($session->status === 'pending')
                                        <span class="px-4 py-2 text-sm font-medium rounded-lg bg-yellow-100 text-yellow-700 dark:bg-yellow-900/50 dark:text-yellow-300">
                                            قيد الانتظار
                                        </span>
                                    @elseif($session->status === 'confirmed')
                                        <button class="px-4 py-2 text-sm font-medium rounded-lg bg-purple-600 text-white hover:bg-purple-700 transition-colors">
                                            عرض التفاصيل
                                        </button>
                                    @elseif($session->status === 'waitlisted')
                                        <span class="px-4 py-2 text-sm font-medium rounded-lg bg-orange-100 text-orange-700 dark:bg-orange-900/50 dark:text-orange-300">
                                            قائمة الانتظار
                                        </span>
                                    @else
                                        <span class="px-4 py-2 text-sm font-medium rounded-lg bg-red-100 text-red-700 dark:bg-red-900/50 dark:text-red-300">
                                            ملغاة
                                        </span>
                                    @endif
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-12">
                                <div class="w-16 h-16 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <x-heroicon-o-calendar class="w-8 h-8 text-gray-400" />
                                </div>
                                <p class="text-gray-500 dark:text-gray-400 text-sm">
                                    لا توجد مجموعات قادمة
                                </p>
                            </div>
                            @endforelse
                            @endif
                        </div>
                    </div>
                </x-filament::card>
            </div>

        </div>

    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('performanceChart');
            if (ctx) {
                const performanceData = @json($performanceData);

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: performanceData.map(d => d.day),
                        datasets: [{
                            label: 'الاشتراكات الكلية',
                            data: performanceData.map(d => d.total),
                            borderColor: 'rgb(147, 51, 234)',
                            backgroundColor: 'rgba(147, 51, 234, 0.1)',
                            fill: true,
                            tension: 0.4,
                            borderWidth: 3,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            pointBackgroundColor: 'rgb(147, 51, 234)',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2
                        }, {
                            label: 'الاشتراكات المؤكدة',
                            data: performanceData.map(d => d.completed),
                            borderColor: 'rgb(59, 130, 246)',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            fill: true,
                            tension: 0.4,
                            borderWidth: 3,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            pointBackgroundColor: 'rgb(59, 130, 246)',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                rtl: true,
                                bodyAlign: 'right',
                                backgroundColor: 'rgba(255, 255, 255, 0.95)',
                                titleColor: '#1f2937',
                                bodyColor: '#1f2937',
                                borderColor: '#e5e7eb',
                                borderWidth: 1,
                                padding: 12,
                                boxPadding: 6,
                                usePointStyle: true,
                                callbacks: {
                                    title: function(context) {
                                        return context[0].label;
                                    },
                                    label: function(context) {
                                        return context.dataset.label + ': ' + context.parsed.y;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.05)',
                                    drawBorder: false
                                },
                                ticks: {
                                    padding: 10,
                                    color: '#6b7280',
                                    stepSize: 1
                                }
                            },
                            x: {
                                grid: {
                                    display: false,
                                    drawBorder: false
                                },
                                ticks: {
                                    padding: 10,
                                    color: '#6b7280'
                                }
                            }
                        },
                        interaction: {
                            mode: 'nearest',
                            axis: 'x',
                            intersect: false
                        }
                    }
                });
            }

            // Subscriptions Donut Chart
            const subscriptionsCtx = document.getElementById('subscriptionsChart');
            if (subscriptionsCtx) {
                const completedSessions = @json($completedSessions);
                const upcomingSessions = @json($upcomingSessions);
                const cancelledBookings = @json($cancelledBookings);

                new Chart(subscriptionsCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['الاشتراكات المؤكدة', 'الاشتراكات القادمة', 'الاشتراكات الملغاة'],
                        datasets: [{
                            data: [completedSessions, upcomingSessions, cancelledBookings],
                            backgroundColor: [
                                'rgb(16, 185, 129)',  // Green
                                'rgb(245, 158, 11)',  // Yellow/Orange
                                'rgb(239, 68, 68)'    // Red
                            ],
                            borderColor: [
                                'rgb(16, 185, 129)',
                                'rgb(245, 158, 11)',
                                'rgb(239, 68, 68)'
                            ],
                            borderWidth: 0,
                            hoverOffset: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        cutout: '70%',
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                rtl: true,
                                bodyAlign: 'right',
                                backgroundColor: 'rgba(255, 255, 255, 0.95)',
                                titleColor: '#1f2937',
                                bodyColor: '#1f2937',
                                borderColor: '#e5e7eb',
                                borderWidth: 1,
                                padding: 12,
                                boxPadding: 6,
                                usePointStyle: true,
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.parsed || 0;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = total > 0 ? ((value / total) * 100).toFixed(0) : 0;
                                        return label + ': ' + value + ' (' + percentage + '%)';
                                    }
                                }
                            }
                        },
                        animation: {
                            animateRotate: true,
                            animateScale: true,
                            duration: 1000,
                            easing: 'easeOutQuart'
                        }
                    }
                });
            }
        });
    </script>
    @endpush

    @push('styles')
    <style>
        /* Custom animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }

        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .hover-lift:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        #performanceChart {
            max-height: 300px;
        }

        [dir="rtl"] canvas {
            direction: ltr;
        }
    </style>
    @endpush
</x-filament-panels::page>
