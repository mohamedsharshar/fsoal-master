<?php

namespace Modules\Adminpanel\Filament\Resources\FeedbackResource\Pages;

use Modules\Adminpanel\Filament\Resources\FeedbackResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateFeedback extends CreateRecord
{
    protected static string $resource = FeedbackResource::class;
}
