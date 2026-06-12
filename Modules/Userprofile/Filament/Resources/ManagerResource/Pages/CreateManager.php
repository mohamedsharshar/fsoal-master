<?php

namespace Modules\Userprofile\Filament\Resources\ManagerResource\Pages;

use Modules\Userprofile\Filament\Resources\ManagerResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateManager extends CreateRecord
{
    protected static string $resource = ManagerResource::class;

    public function mutateFormDataBeforeCreate(array $data): array
    {
        $data['force_reset_pswrd'] = 1;
        $data['email_verified_at'] = null;
        $data['status'] = 'active';
        $data['register_steps'] = 8;

        return $data;
    }
}
