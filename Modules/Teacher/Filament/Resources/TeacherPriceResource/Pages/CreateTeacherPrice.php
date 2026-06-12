<?php

namespace Modules\Teacher\Filament\Resources\TeacherPriceResource\Pages;

use Modules\Teacher\Filament\Resources\TeacherPriceResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateTeacherPrice extends CreateRecord
{
    protected static string $resource = TeacherPriceResource::class;
    public function getSubNavigation(): array
    {
        if (filled($cluster = static::getCluster())) {
            return $this->generateNavigationItems($cluster::getClusteredComponents());
        }

        return [];
    }

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        $records = [];

        if (isset($data['subject_prices'])) {
            foreach ($data['subject_prices'] as $subjectPrice) {
                $subjectPrice['teacher_id'] = Auth::id();
                $records[] = static::getModel()::create($subjectPrice);
            }
        }

        return $records[0] ?? static::getModel()::create(['teacher_id' => Auth::id()]);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
