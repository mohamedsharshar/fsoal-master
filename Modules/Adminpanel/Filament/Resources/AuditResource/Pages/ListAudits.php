<?php

namespace Modules\Adminpanel\Filament\Resources\AuditResource\Pages;

use Modules\Adminpanel\Filament\Resources\AuditResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAudits extends ListRecords
{
    protected static string $resource = AuditResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }

    public function getTitle(): string
    {
        return __('ms_lang.audits');
    }
}
