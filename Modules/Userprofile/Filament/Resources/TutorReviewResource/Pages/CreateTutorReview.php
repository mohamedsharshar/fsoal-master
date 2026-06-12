<?php

namespace Modules\Userprofile\Filament\Resources\TutorReviewResource\Pages;

use Modules\Userprofile\Filament\Resources\TutorReviewResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTutorReview extends CreateRecord
{
    protected static string $resource = TutorReviewResource::class;
        protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
