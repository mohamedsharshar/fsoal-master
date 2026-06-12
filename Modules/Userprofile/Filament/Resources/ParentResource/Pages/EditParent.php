<?php

namespace Modules\Userprofile\Filament\Resources\ParentResource\Pages;

use Modules\Userprofile\Filament\Resources\TutorReviewResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Modules\Userprofile\Filament\Resources\ParentResource;

class EditParent extends EditRecord
{
    protected static string $resource = ParentResource::class;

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
