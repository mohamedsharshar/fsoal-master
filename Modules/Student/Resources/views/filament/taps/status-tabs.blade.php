<div class="fi-ta-header flex flex-col gap-3 px-4 py-3 sm:px-6 lg:px-8">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex space-x-1 rtl:space-x-reverse overflow-x-auto">
            <a href="{{ request()->fullUrlWithQuery(['status' => 'active']) }}"
               class="@if(request()->query('status', 'active') === 'active') bg-primary-500 text-white @else bg-gray-200 text-gray-700 @endif px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200 hover:bg-primary-400 hover:text-white">
                القادمة
            </a>
            <a href="{{ request()->fullUrlWithQuery(['status' => 'completed']) }}"
               class="@if(request()->query('status') === 'completed') bg-primary-500 text-white @else bg-gray-200 text-gray-700 @endif px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200 hover:bg-primary-400 hover:text-white">
                المكتملة
            </a>
            <a href="{{ request()->fullUrlWithQuery(['status' => 'cancelled']) }}"
               class="@if(request()->query('status') === 'cancelled') bg-primary-500 text-white @else bg-gray-200 text-gray-700 @endif px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200 hover:bg-primary-400 hover:text-white">
                الملغاة
            </a>
            <a href="{{ request()->fullUrlWithQuery(['status' => 'missed']) }}"
               class="@if(request()->query('status') === 'missed') bg-primary-500 text-white @else bg-gray-200 text-gray-700 @endif px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200 hover:bg-primary-400 hover:text-white">
                الفائتة
            </a>
        </div>
    </div>
</div>