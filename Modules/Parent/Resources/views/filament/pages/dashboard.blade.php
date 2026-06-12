<x-filament::page>
    <x-filament::widgets
        :widgets="$this->getHeaderWidgets()"
        :columns="3"
        class="col-span-full"
    />

    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
        <x-filament::card>
            <h2 class="text-lg font-semibold mb-4">Student Information</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500">Name</p>
                    <p class="font-medium">{{ $record->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Class</p>
                    <p class="font-medium">{{ $record->class->name ?? 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Email</p>
                    <p class="font-medium">{{ $record->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Attendance Rate</p>
                    <p class="font-medium">92%</p>
                </div>
            </div>
        </x-filament::card>

        <x-filament::card>
            <h2 class="text-lg font-semibold mb-4">Academic Performance</h2>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-sm font-medium">Mathematics</span>
                        <span class="text-sm font-medium">92%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" style="width: 92%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-sm font-medium">Science</span>
                        <span class="text-sm font-medium">85%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-500 h-2 rounded-full" style="width: 85%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-sm font-medium">English</span>
                        <span class="text-sm font-medium">78%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-purple-500 h-2 rounded-full" style="width: 78%"></div>
                    </div>
                </div>
            </div>
        </x-filament::card>
    </div>

    <x-filament::card class="mt-6">
        <h2 class="text-lg font-semibold mb-4">Recent Activities</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left table-auto">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-4 py-2 font-medium">Subject</th>
                        <th class="px-4 py-2 font-medium">Activity</th>
                        <th class="px-4 py-2 font-medium">Date</th>
                        <th class="px-4 py-2 font-medium">Score</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b">
                        <td class="px-4 py-2">Mathematics</td>
                        <td class="px-4 py-2">Algebra Test</td>
                        <td class="px-4 py-2">Oct 12, 2023</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">95%</span>
                        </td>
                    </tr>
                    <tr class="border-b">
                        <td class="px-4 py-2">Science</td>
                        <td class="px-4 py-2">Physics Quiz</td>
                        <td class="px-4 py-2">Oct 10, 2023</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">88%</span>
                        </td>
                    </tr>
                    <tr class="border-b">
                        <td class="px-4 py-2">English</td>
                        <td class="px-4 py-2">Essay Assignment</td>
                        <td class="px-4 py-2">Oct 8, 2023</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded-full text-xs">82%</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </x-filament::card>
</x-filament::page>