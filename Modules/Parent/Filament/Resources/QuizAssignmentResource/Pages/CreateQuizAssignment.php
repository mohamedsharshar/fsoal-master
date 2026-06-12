<?php

namespace Modules\Parent\Filament\Resources\QuizAssignmentResource\Pages;

use Modules\Student\Filament\Resources\QuizAssignmentResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateQuizAssignment extends CreateRecord
{
    protected static string $resource = QuizAssignmentResource::class;
}
