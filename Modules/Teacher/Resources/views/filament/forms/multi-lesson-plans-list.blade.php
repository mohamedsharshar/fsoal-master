<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div x-data="{
        state: $wire.$entangle('{{ $getStatePath() }}'),
    }">
        <div x-data="{
            expanded: true,
            search: @entangle('search'),
        }" class="w-full">
            <!-- Header Button -->
            <button type="button" @click="expanded = !expanded"
                class="w-full flex justify-between items-center border rounded-lg px-4 py-3 bg-white shadow-sm text-right">
                <div>
                    <p class="font-semibold text-gray-800"
                        x-text="'{{ __('اختر من الخطط الموجودة مسبقًا') }}'">
                    </p>
                </div>

                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-5 w-5 text-gray-500 transform transition-transform duration-200"
                    :class="expanded ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <!-- Expanding Content -->
            <div x-show="expanded" x-collapse x-transition
                class="mt-3 border rounded-lg bg-white shadow-sm overflow-hidden">
                <!-- Search -->
                <div class="p-3 border-b">
                    <div class="relative">
                        <x-filament::input.wrapper>
                            <x-filament::input wire:model.live='lessonPlanSearch' placeholder="{{ __('ms_lang.search_by_name') }}" />
                        </x-filament::input.wrapper>
                    </div>
                </div>

                <!-- Options List -->
                <div class="max-h-64 overflow-y-auto">
                        @foreach ($plans as $plan)
                            <div class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 cursor-pointer border-b">
                                <div class="flex flex-col text-right w-full">
                                    <span class="font-medium text-gray-900">{{ $plan->title }}</span>
                                    <span class="text-sm text-gray-500">{{ parseDate($plan->created_at)?->translatedFormat('F d, Y') }}</span>
                                </div>
                                <input type="checkbox"
                                    class="h-4 w-4 text-primary-600 border-gray-300 focus:ring-primary-500"
                                    value="{{ $plan->id }}" wire:model="{{ "sections.$index.lesson_plans" }}" style="width: 32px; height: 32px; border-radius: 8px;"/>
                            </div>
                        @endforeach

                    @if ($plans->isEmpty())
                        <div class="text-center py-4 text-gray-500 text-sm">
                            {{ __('لا توجد خطط مطابقة') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-dynamic-component>
