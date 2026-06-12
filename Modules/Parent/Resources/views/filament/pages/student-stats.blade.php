<x-filament-panels::page>




    {{-- Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">ساعات الدراسة الشهرية</h3>
                    <p class="text-2xl font-bold text-blue-600">{{ $monthlyHours }} ساعة</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">الجلسات المكتملة</h3>
                    <p class="text-2xl font-bold text-green-600">{{ $completedSessions }} جلسة</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">عدد المواد</h3>
                    <p class="text-2xl font-bold text-purple-600">{{ count($subjectsData) }} مادة</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Subjects Progress --}}
    <div class="bg-white rounded-lg shadow mb-8">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">تقدم المواد الدراسية</h3>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($subjectsData as $subject => $sessions)
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-base font-medium text-gray-700">{{ $subject }}</span>
                        <span class="text-sm font-medium text-gray-700">{{ $sessions }} جلسات</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        @php
                            $percentage = ($sessions / max($monthlyHours, 1)) * 100;
                            $color = match(true) {
                                $percentage >= 70 => 'bg-green-600',
                                $percentage >= 40 => 'bg-yellow-400',
                                default => 'bg-red-600'
                            };
                        @endphp
                        <div class="h-2.5 rounded-full {{ $color }}" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Feedback Table --}}
    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">سجل الجلسات</h3>
        </div>
        <div class="p-6">
            {{ $this->table }}
        </div>
    </div>
</x-filament-panels::page>