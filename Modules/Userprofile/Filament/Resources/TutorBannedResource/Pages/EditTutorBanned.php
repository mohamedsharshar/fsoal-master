<?php

namespace Modules\Userprofile\Filament\Resources\TutorBannedResource\Pages;

use Modules\Userprofile\Filament\Resources\TutorBannedResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTutorBanned extends EditRecord
{
    protected static string $resource = TutorBannedResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        


          Actions\CreateAction::make('back')
                ->label(__('ms_lang.back_to_list'))
                ->icon('heroicon-o-arrow-left')
                ->url(fn () => static::getResource()::getUrl('index'))
                ->color('gray'),
        ];
    }


  protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }



}
