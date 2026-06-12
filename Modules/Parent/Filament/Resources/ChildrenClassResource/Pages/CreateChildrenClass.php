<?php

namespace Modules\Parent\Filament\Resources\ChildrenClassResource\Pages;

use Modules\Parent\Filament\Resources\ChildrenClassResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateChildrenClass extends CreateRecord
{
    protected static string $resource = ChildrenClassResource::class;
}
