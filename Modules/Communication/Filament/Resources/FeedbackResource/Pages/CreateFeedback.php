<?php

namespace Modules\Communication\Filament\Resources\FeedbackResource\Pages;

use Modules\Communication\Filament\Resources\FeedbackResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateFeedback extends CreateRecord
{
    protected static string $resource = FeedbackResource::class;
}
