<?php

namespace Modules\Payment\Filament\Resources\WalletAdjustmentResource\Pages;

use Modules\Payment\Filament\Resources\WalletAdjustmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWalletAdjustments extends ListRecords
{
    protected static string $resource = WalletAdjustmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
           Actions\CreateAction::make()
            ->label(__('ms_lang.adjust_balance')),
        ];
    }
}
