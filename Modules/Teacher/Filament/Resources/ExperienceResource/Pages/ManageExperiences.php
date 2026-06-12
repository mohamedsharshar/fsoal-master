<?php

namespace Modules\Teacher\Filament\Resources\ExperienceResource\Pages;

use Modules\Teacher\Filament\Resources\ExperienceResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageExperiences extends ManageRecords
{
    protected static string $resource = ExperienceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make() ->after(function ($record, $livewire) {
                    $livewire->dispatch('record-saved-successfully');
                }),
        ];
    }
}
