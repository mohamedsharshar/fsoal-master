<?php

namespace Modules\Adminpanel\Filament\Resources\TicketResource\Pages;

use Modules\Adminpanel\Filament\Resources\TicketResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateTicket extends CreateRecord
{
    protected static string $resource = TicketResource::class;

}
