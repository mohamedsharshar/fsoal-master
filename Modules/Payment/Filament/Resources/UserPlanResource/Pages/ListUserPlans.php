<?php

namespace Modules\Payment\Filament\Resources\UserPlanResource\Pages;

use Modules\Payment\Filament\Resources\UserPlanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListUserPlans extends ListRecords
{
    protected static string $resource = UserPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
          //  Actions\CreateAction::make(),
        ];
    }
}
