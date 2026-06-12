<?php

namespace Modules\Adminpanel\Filament\Resources\AuditResource\Pages;

use Modules\Adminpanel\Filament\Resources\AuditResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateAudit extends CreateRecord
{
    protected static string $resource = AuditResource::class;
}
