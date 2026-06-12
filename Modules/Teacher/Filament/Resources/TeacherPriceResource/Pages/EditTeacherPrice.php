<?php

namespace Modules\Teacher\Filament\Resources\TeacherPriceResource\Pages;

use Modules\Teacher\Filament\Resources\TeacherPriceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditTeacherPrice extends EditRecord
{
    protected static string $resource = TeacherPriceResource::class;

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

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['subject_prices'] = [
            [
                'subject_id' => $data['subject_id'],
                'hourly_rate' => $data['hourly_rate'],
                'duration_30_enabled' => $data['duration_30_enabled'],
                'duration_45_enabled' => $data['duration_45_enabled'],
                'duration_60_enabled' => $data['duration_60_enabled'],
            ]
        ];
        // dd($data);
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (isset($data['subject_prices']) && count($data['subject_prices']) > 0) {
            $firstSubject = $data['subject_prices'][0];

            $data['subject_id'] = $firstSubject['subject_id'];
            $data['hourly_rate'] = $firstSubject['hourly_rate'];
            $data['duration_30_enabled'] = $firstSubject['duration_30_enabled'] ?? true;
            $data['duration_45_enabled'] = $firstSubject['duration_45_enabled'] ?? true;
            $data['duration_60_enabled'] = $firstSubject['duration_60_enabled'] ?? true;
        }

        $data['teacher_id'] = Auth::id();

        unset($data['subject_prices']);

        return $data;
    }

    public function mount(int | string $record): void
    {
        $this->record = $this->resolveRecord($record);

        if ($this->record->teacher_id !== Auth::id()) {
            abort(403);
        }

        $this->fillForm();
    }
}
