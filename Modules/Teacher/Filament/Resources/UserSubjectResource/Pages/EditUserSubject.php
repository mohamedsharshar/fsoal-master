<?php

namespace Modules\Teacher\Filament\Resources\UserSubjectResource\Pages;

use App\Models\CountryCity;
use App\Models\UserLang;
use App\Models\UserSubject;
use Modules\Teacher\Filament\Resources\UserSubjectResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class EditUserSubject extends EditRecord
{
    protected static string $resource = UserSubjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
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
        $filtered = array_filter($data, fn($v) => $v !== null);

        // foreach ($filtered as $lang => $level) {
        //    $countries = CountryCity::where('lang', $lang)->get()->pluck('id')->toArray();

        //    foreach ($countries as $country) {

        //         UserLang::updateOrCreate([
        //             'user_id'
        //         ])

        //    }
        // }

        dd();
    }
}
