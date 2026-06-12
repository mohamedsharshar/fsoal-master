<?php



namespace Modules\Teacher\Filament\Resources\UserCurriculumSubjectResource\Pages;
use Modules\Teacher\Filament\Resources\UserCurriculumSubjectResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUserCurriculumSubject extends EditRecord
{
    protected static string $resource = UserCurriculumSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
