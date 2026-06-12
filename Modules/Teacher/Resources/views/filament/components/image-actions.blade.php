<div style="margin-top: 10px; display: flex; gap: 10px;">
    <x-filament::button color="primary" size="sm" wire:click="editImage">
        <i class="heroicon-o-pencil-square w-4 h-4"></i> Edit
    </x-filament::button>

    <x-filament::button color="danger" size="sm" wire:click="deleteImage">
        <i class="heroicon-o-trash w-4 h-4"></i> Delete
    </x-filament::button>
</div>
