<?php

namespace Modules\Parent\Filament\Resources\ParentProfileResource\Pages;

use Modules\Parent\Filament\Resources\ParentProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewParentProfile extends ViewRecord
{
    protected static string $resource = ParentProfileResource::class;
    public function getSubNavigation(): array
    {
        if (filled($cluster = static::getCluster())) {
            return $this->generateNavigationItems($cluster::getClusteredComponents());
        }

        return [];
    }

    public function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }   
}
