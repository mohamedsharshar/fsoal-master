<?php

namespace Modules\Userprofile\Filament\Resources\TutorReviewResource\Pages;

use Modules\Userprofile\Filament\Resources\TutorReviewResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Model;

class ListTutorReviews extends ListRecords
{
    protected static string $resource = TutorReviewResource::class;



protected function getTableRecordUrl(Model $record): ?string
{
  
    return null; // 🚫 disables the clickable row
}

    protected function getHeaderActions(): array
    {
        return [
          //  Actions\CreateAction::make(),
        ];
    }
}
