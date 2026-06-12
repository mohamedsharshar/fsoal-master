@php
    $id = $getState();
    // dd($id);
    if($id) {
        $chosenPlan = \App\Models\LessonPlan::find($id);
    }
@endphp
<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div x-data="{
        state: $wire.$entangle('{{ $getStatePath() }}'),
    }">
        <div class="w-full">
            <!-- Header Button -->
            <button type="button"
                class="w-full flex justify-between items-center border rounded-lg px-4 py-3 bg-white shadow-sm text-right">
                <div>
                    <p class="font-semibold text-gray-800"
                        x-text="'{{ isset($chosenPlan) ? $chosenPlan->title : __('ms_lang.choose_lesson_plan') }}'">
                    </p>
                </div>
            </button>

            <!-- Expanding Content -->
            <div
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
                        <label for="selectPlan-{{ $loop->iteration }}" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 cursor-pointer border-b">
                            <input type="radio"
                                class="h-4 w-4 text-primary-600 border-gray-300 focus:ring-primary-500"
                                value="{{ $plan->id }}" wire:model.change="{{ $getStatePath() }}" id="selectPlan-{{ $loop->iteration }}" />
                            <div class="flex flex-col text-right w-full">
                                <span class="font-medium text-gray-900">{{ $plan->title }}</span>
                                <span class="text-sm text-gray-500">{{ parseDate($plan->created_at)?->translatedFormat('F d, Y') }}</span>
                            </div>
                        </label>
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
