<div class="fi-ta-empty-state px-6 py-12">
    <div class="fi-ta-empty-state-content mx-auto grid max-w-lg justify-items-center text-center">
        <div class="fi-ta-empty-state-image mb-4">
            <img src="{{ asset('uploads/images/lesson.png') }}"
                 alt="Empty state"
                 style="width: 250px; max-width: 100%; height: auto;">
        </div>

        <h4 class="fi-ta-empty-state-heading text-base font-semibold text-gray-950 dark:text-white">
            لا توجد خطط دروس
        </h4>

        <p class="fi-ta-empty-state-description text-sm text-gray-500 dark:text-gray-400">
            ابدأ بإنشاء أول خطة درس الآن
        </p>

        <div class="fi-ta-empty-state-actions mt-6">
            <x-filament::button
                wire:click="mountAction('create')"
                color="primary"
                icon="heroicon-o-plus"
                size="lg"
            >
                إنشاء خطة الدرس الأولى
            </x-filament::button>
        </div>
    </div>
</div>
