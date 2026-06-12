<?php

namespace Modules\Communication\Filament\Resources\LessonResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use Modules\Communication\Filament\Resources\LessonResource;
use App\Models\Lesson;
use Filament\Actions\Action;
  use Illuminate\Support\Str;

class CreateLesson extends CreateRecord
{
    protected static string $resource = LessonResource::class;

    // protected function afterCreate(): void
    // {
    //     /** @var Lesson $lesson */
    //        $this->record->syncBbbMeeting();

    // }



protected function mutateFormDataBeforeCreate(array $data): array
{
    $data['meeting_id'] = 'bbb-' . time() . '-' . Str::random(10);

    $data['teacher_link'] = env('APP_URL') . "/communication/bbb-links/{$data['meeting_id']}/{$data['teacher_id']}";
    $data['student_link'] = env('APP_URL') . "/communication/bbb-links/{$data['meeting_id']}/{$data['student_id']}";

    return $data;
}


 protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

  protected function getHeaderActions(): array
    {
        return [
               Action::make('back')
                ->label(__('ms_lang.back_to_list'))
                ->icon('heroicon-o-arrow-left')
                ->url(fn () => LessonResource::getUrl('index'))  // ⬅️ إلى صفحة دروس
                ->color('gray'),
            // Actions\CreateAction::make(),
        ];
    }


}