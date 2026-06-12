<?php

namespace Modules\Student\Filament\Resources\EnrollmentResource\Pages;

use Modules\Student\Filament\Resources\EnrollmentResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateEnrollment extends CreateRecord
{
    protected static string $resource = EnrollmentResource::class;
}
