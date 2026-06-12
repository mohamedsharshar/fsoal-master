<?php

namespace Modules\Student\Filament\Resources\StudentProfileResource\Pages;

use Modules\Student\Filament\Resources\StudentProfileResource;
use Filament\Resources\Pages\Page;

class CustomPage extends Page
{
    protected static string $resource = StudentProfileResource::class;

    protected static string $view = 'modules.student.filament.resources.student-profile-resource.pages.custom-page';
}
