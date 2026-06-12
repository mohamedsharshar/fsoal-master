<x-dynamic-component
    :component="$getFieldWrapperView()"
    :field="$field"
>
    <div
        x-data="{
            state: $wire.$entangle('{{ $getStatePath() }}'),
        }"
    >
        {{ $this->table }}
    </div>
</x-dynamic-component>
