<?php

namespace Modules\Communication\Filament\Resources\LessonResource\Pages;

use Modules\Communication\Filament\Resources\LessonResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions\Action;

class EditLesson extends EditRecord
{
    protected static string $resource = LessonResource::class;



    // protected function afterSave(): void
    // {
    //        $this->record->syncBbbMeeting();

    // }




     protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }



  protected function getHeaderActions(): array
    {


        return [

               Actions\DeleteAction::make(),

               Action::make('back')
                ->label(__('ms_lang.back_to_list'))
                ->icon('heroicon-o-arrow-left')
                ->url(fn () => LessonResource::getUrl('index'))  // ⬅️ إلى صفحة دروس
                ->color('gray'),
            // Actions\CreateAction::make(),

        ];
    }






}
