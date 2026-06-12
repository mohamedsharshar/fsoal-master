<?php

namespace Modules\Adminpanel\Filament\Resources\RoleResource\Pages;

use Modules\Adminpanel\Filament\Resources\RoleResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateRole extends CreateRecord
{
    protected static string $resource = RoleResource::class;
}
