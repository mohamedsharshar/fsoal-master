<?php

namespace Modules\Payment\Filament\Resources\UserPlanResource\Pages;

use Modules\Payment\Filament\Resources\UserPlanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditUserPlan extends EditRecord
{
    protected static string $resource = UserPlanResource::class;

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
