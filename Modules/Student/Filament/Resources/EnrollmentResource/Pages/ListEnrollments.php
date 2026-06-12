<?php

namespace Modules\Student\Filament\Resources\EnrollmentResource\Pages;

use Modules\Student\Filament\Resources\EnrollmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;

class ListEnrollments extends ListRecords
{
    protected static string $resource = EnrollmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            Tab::make('upcoming')
                ->label(__('ms_lang.upcoming'))
                ->modifyQueryUsing(fn($query) => $query->whereHas('teacherGroup', fn($q) => $q->whereNotIn('status', ['completed', 'cancelled']))),
              Tab::make('finished')
                ->label(__('ms_lang.completed'))
                ->modifyQueryUsing(fn($query) => $query->whereHas('teacherGroup', fn($q) => $q->where('status', 'completed'))),
            Tab::make('canceled')
                ->label(__('ms_lang.cancelled'))
                ->modifyQueryUsing(fn($query)  => $query->whereHas('teacherGroup', fn($q) => $q->where('status', 'cancelled'))),
        ];
    }
}
