<?php

namespace Modules\Payment\Filament\Resources\TransactionResource\Pages;

use Modules\Payment\Filament\Resources\TransactionResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions;

class ListTransactions extends ListRecords
{
    protected static string $resource = TransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\ExportAction::make('export')->label('⬇ تصدير إلى CSV'),
        ];
    }
} 