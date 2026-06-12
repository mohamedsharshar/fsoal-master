<?php

namespace Modules\Teacher\Filament\Resources\TeacherProfileResource\Pages;

use Modules\Teacher\Filament\Resources\TeacherProfileResource;
use Filament\Resources\Pages\Page;

class CustomPage extends Page
{
    protected static string $resource = TeacherProfileResource::class;

    protected static string $view = 'modules.teacher.filament.resources.teacher-profile-resource.pages.custom-page';
}
