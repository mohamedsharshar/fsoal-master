<?php

namespace Modules\Parent\Filament\Resources\ChildrenPrivateClassResource\Pages;

use Modules\Parent\Filament\Resources\ChildrenPrivateClassResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateChildrenPrivateClass extends CreateRecord
{
    protected static string $resource = ChildrenPrivateClassResource::class;
}
