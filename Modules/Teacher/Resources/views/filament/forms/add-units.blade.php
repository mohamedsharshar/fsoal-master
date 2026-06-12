<div class="space-y-6">
    {{-- Header Section --}}
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-gray-900">إدارة المناهج الرئيسية</h2>
            <x-filament::button outlined class="px-[8px] py-[16px]" wire:click='addSection()' icon="heroicon-o-plus">
                <span>@lang('ms_lang.add_section')</span>
            </x-filament::button>
            @error('sections')
                <span class="text-red-500">* {{ $message }}</span>
            @enderror
        </div>

        <p class="text-sm text-gray-600 leading-relaxed">
            قم بتجميع الدورة التدريبية الخاصة بك عن طريق إنشاء أقسام و إضافة محاضرات و مرام تدريبية لكل قسم ، بالنسبة
            للدورات المجانية ، يجب أن تكون للدة الإجمالية لمحتوى الدورة ( مقاطع الفيديو ) أقل من ساعتين
        </p>
    </div>

    {{-- Chapter Section --}}
    {{-- @foreach ($sections as $index => $section) --}}
        {{ $this->sectionForm }}
    {{-- @endforeach --}}
    {{-- @foreach ($sections as $index => $section)
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">@lang('ms_lang.add_unit_info') @lang('ms_lang.the_' . $loop->iteration)</h3>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        @lang('ms_lang.unit_title') <span class="text-red-500">*</span>
                    </label>
                    <div class="flex gap-2">
                        <x-filament::input.wrapper :valid="!$errors->has('sectoins.{{ $index }}.title')" type="text" class="p-1 w-full">
                            <x-filament::input type="text" wire:model="sectoins.{{ $index }}.title" placeholder="{{ __('ms_lang.unit_title') }}" />
                        </x-filament::input.wrapper>

                        <x-filament::button labelSrOnly="true" color="primary" outlined wire:click='removeSection({{ $index }})' icon="heroicon-o-trash" label="">
                        </x-filament::button>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="border border-gray-300 rounded-lg">
                        {{ $this->richEditor }}
                    </div>
                </div>
            </div>

            <div class="p-6 flex gap-3">
                <x-filament::button color="gray" outlined class="flex-1">
                    اضف اختبار على الوحدة
                </x-filament::button>

                <x-filament::button color="primary" class="flex-1">
                    اضف درس الوحدة
                </x-filament::button>
            </div>
        </div>
    @endforeach --}}
    <style>
        /* RTL Support */
        [dir="rtl"] {
            direction: rtl;
            text-align: right;
        }
    
        /* Ensure proper font for Arabic text */
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
        }
    </style>
</div>

