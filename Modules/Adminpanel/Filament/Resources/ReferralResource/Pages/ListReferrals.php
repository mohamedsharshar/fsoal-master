<?php

namespace Modules\Adminpanel\Filament\Resources\ReferralResource\Pages;

use Modules\Adminpanel\Filament\Resources\ReferralResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListReferrals extends ListRecords
{
    protected static string $resource = ReferralResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }

    public function getHeaderWidgets(): array
    {
        return [
            ReferralResource\Widgets\Referralkpi::class,
        ];
    }
}
