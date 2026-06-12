<?php

namespace Modules\Teacher\Filament\Resources\PaymentResource\Pages;

use App\Models\UserDetail;
use Modules\Teacher\Filament\Resources\PaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditPayment extends EditRecord
{
    protected static string $resource = PaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }

    public function getSubNavigation(): array
    {
        if (filled($cluster = static::getCluster())) {
            return $this->generateNavigationItems($cluster::getClusteredComponents());
        }

        return [];
    }

    public function mutateFormDataBeforeSave(array $data): array
    {
        UserDetail::updateOrCreate([
            'user_id' => Auth::id(),
        ], [
            'bank_name' => $data['bank_name'] ?? null,
            'bank_owner' => $data['owner_name'] ?? null,
            'iban' => $data['iban'] ?? null,
            'swift' => $data['swift'] ?? null,
            'bank_address' => $data['bank_address'] ?? null,
        ]);

        // Notification::make()
        //     ->title(__('ms_lang.updated_successfully'))
        //     ->success()
        //     ->send();

        return [];
    }

    public function mount($record): void
    {
        $this->record = $this->resolveRecord($record);

        $details =Auth::user()->details()->first();

        $this->form->fill([
            'bank_name' => $details->bank_name ?? null,
            'owner_name' => $details->bank_owner ?? null,
            'iban' => $details->iban ?? null,
            'swift' => $details->swift ?? null,
            'bank_address' => $details->bank_address ?? null,
        ]);
    }


     protected function getSaveFormAction(): \Filament\Actions\Action
    {
        return parent::getSaveFormAction()
            ->label(__('حفظ التغييرات'))

            ->icon('heroicon-o-check-circle')
            ->extraAttributes([
                'class' => 'px-6 py-2',
                'style' => 'width:70%',
            ]);
    }

    protected function getCancelFormAction(): \Filament\Actions\Action
    {
         return parent::getCancelFormAction()
        ->visible(false); 
    }
}
