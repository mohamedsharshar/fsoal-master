<div>
<div style="text-align: center; width: 100%;">
    <img src="{{ asset("uploads/$image") }}" alt="{{ $name }}" style="border-radius: 999px; margin: auto auto;">
</div>
<div>
    <label>
        {{ __('ms_lang.name') }}
    </label>
    <x-filament::input.wrapper disabled>
        <x-filament::input
            type="text"
            value="{{ $name }}"
            readonly
        />
    </x-filament::input.wrapper>
</div>
</div>    
