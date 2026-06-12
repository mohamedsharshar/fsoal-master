<?php

namespace Modules\Adminpanel\Filament\Resources\CountryCityResource\Pages;

use Modules\Adminpanel\Filament\Resources\CountryCityResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;

class ListCountryCities extends ListRecords
{
    protected static string $resource = CountryCityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'All' => Tab::make('All')->label(__('ms_lang.all')),
            'countries' => Tab::make('countries')->label(__('ms_lang.countries'))->modifyQueryUsing(fn($query) => $query->where('parent_id', 0)),
            'cities' => Tab::make('cities')->label(__('ms_lang.cities'))->modifyQueryUsing(fn($query) => $query->whereNot('parent_id', 0)),
            ];
    }
}
