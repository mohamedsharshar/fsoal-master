<div dir="{{ App::isLocale('ar') ? 'ltr' : 'rtl' }}" class="space-y-4">
    <div class="w-full flex justify-between">
        <div class="text-gray-700 font-medium text-end">
            @lang('ms_lang.difficulty'): <span class="text-black font-semibold">@lang("ms_lang.level_$question->difficulty")</span>
        </div>

        <div class="text-end text-lg font-semibold leading-relaxed">
            {{ $question->question_text }}
        </div>
    </div>

    <div class="space-y-3">
        @foreach ($question->options ?? [0.2, 0.1, 0.6] as $option)
            <label
                class="flex items-center justify-between border border-gray-200 rounded-xl px-4 py-3 hover:bg-gray-50 transition cursor-pointer">
                <div class="flex items-center gap-3">
                    <input type="{{ $question->type == 'multi_choices' ? 'checkbox' : 'radio' }}" class="h-5 w-5 text-purple-600 border-gray-300 rounded focus:ring-purple-500"
                        value="{{ is_object($option) ? $option->id : $option }}">
                </div>
                <span class="text-gray-700 font-medium">
                    {{ is_object($option) ? $option->option_text : $option }}
                </span>
            </label>
        @endforeach
    </div>

    <div class="pt-4">
        <x-filament::button type="submit" color="primary" class="w-full py-3 text-lg font-semibold">
            @lang('ms_lang.submit')
        </x-filament::button>
    </div>
</div>
