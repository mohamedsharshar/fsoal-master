<?php

namespace Modules\Parent\Filament\Resources\PaymentResource\Pages;

use App\Models\UserDetail;
use Modules\Parent\Filament\Resources\PaymentResource;
use Filament\Actions;
use Filament\Notifications\Notification;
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
            'bank_name' => $data['bank_name'],
            'bank_owner' => $data['owner_name'],
            'iban' => $data['iban'],
            'swift' => $data['swift'],
            'bank_address' => $data['bank_address'],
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

        $details =Auth::user()->details()->firstOrCreate();
        
        $this->form->fill([
            'bank_name' => $details->bank_name,
            'owner_name' => $details->bank_owner,
            'iban' => $details->iban,
            'swift' => $details->swift,
            'bank_address' => $details->bank_address,
        ]);
    }
}
