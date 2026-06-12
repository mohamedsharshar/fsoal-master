<div class="flex flex-row p-4 items-center gap-2 w-full space-y-1">
    @php
        if($maxStudents) {
            $percentage = ($enrollments / $maxStudents) * 100;
        } else {
            $percentage = 0;
        };
    @endphp
    <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
        <div class="h-2.5 rounded-full bg-primary-500" style="width: {{ $percentage }}%">
        </div>
    </div>

    <div class="text-sm text-gray-700 m-0 dark:text-gray-300 text-bold" style="margin: 0;">
        {{ $enrollments }} / {{ $maxStudents }}
    </div>
</div>
