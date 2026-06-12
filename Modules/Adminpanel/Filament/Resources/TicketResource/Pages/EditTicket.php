<?php

namespace Modules\Adminpanel\Filament\Resources\TicketResource\Pages;

use Modules\Adminpanel\Filament\Resources\TicketResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTicket extends EditRecord
{
    protected static string $resource = TicketResource::class;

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
