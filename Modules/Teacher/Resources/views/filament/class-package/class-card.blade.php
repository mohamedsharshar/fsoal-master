<div class="flex items-center justify-between p-4 bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="flex items-center gap-3">
        <img src="{{ $record->teacher->profile_photo_url ?? asset('default-avatar.png') }}" class="w-10 h-10 rounded-full" alt="">
        <div>
            <div class="font-semibold">سسش</div>
            <div class="text-sm text-gray-500">ييؤيي</div>
        </div>
    </div>

    <div class="text-center">
        <div class="font-bold text-gray-800">يسؤء</div>
        <div class="text-sm text-gray-500">ثقثقث</div>
        <div class="flex gap-2 mt-1">
            <span class="px-2 py-1 bg-purple-100 text-purple-700 text-xs rounded-md">مدة 23 دقيقة</span>
            <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded-md">500</span>
        </div>
    </div>

    <div class="text-right">
        <div class="text-sm text-gray-600">
           1121
        </div>
        <div class="text-xs text-gray-400">
           2121
        </div>

        <div class="flex justify-end gap-2 mt-2">
            <x-filament::button icon="heroicon-o-eye" color="gray" size="xs" tag="a" href="#">
                عرض
            </x-filament::button>

            @if(!empty($record->student_link))
                <x-filament::button icon="heroicon-o-video-camera" color="primary" size="xs" tag="a" href="{{ $record->student_link }}" target="_blank">
                    دخول
                </x-filament::button>
            @endif
        </div>
    </div>
</div>
