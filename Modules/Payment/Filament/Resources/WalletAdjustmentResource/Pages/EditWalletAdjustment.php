<?php

namespace Modules\Payment\Filament\Resources\WalletAdjustmentResource\Pages;

use Modules\Payment\Filament\Resources\WalletAdjustmentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWalletAdjustment extends EditRecord
{
    protected static string $resource = WalletAdjustmentResource::class;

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
