<?php

namespace Modules\Parent\Filament\Resources\ChildrenPrivateClassResource\Pages;

use Modules\Parent\Filament\Resources\ChildrenPrivateClassResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;

class ListChildrenPrivateClasses extends ListRecords
{
    protected static string $resource = ChildrenPrivateClassResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
            // Actions\Action::make('change_')
        ];
    }

    public function getTabs(): array
    {
        return [
            // Tab::make('all')
            //     ->label(__('ms_lang.all'))
            //     ->modifyQueryUsing(fn($query) => $query),
            Tab::make('upcoming')
                ->label(__('ms_lang.upcoming'))
                ->modifyQueryUsing(
                    fn($query) =>
                    $query->whereHas(
                        'teacherGroup',
                        fn($q) =>
                        $q->where('class_start_time', '>', now())
                            ->where('status', '!=', 'cancelled')
                    )
                ),

            Tab::make('in_progress')
                ->label(__('ms_lang.class_in_progress'))
                ->modifyQueryUsing(
                    fn($query) =>
                    $query->whereHas(
                        'teacherGroup',
                        fn($q) =>
                        $q->where('class_start_time', '<=', now())
                            ->whereRaw('DATE_ADD(class_start_time, INTERVAL duration_minutes MINUTE) > ?', [now()])
                            ->where('status', '!=', 'cancelled')
                    )
                ),

            Tab::make('finished')
                ->label(__('ms_lang.completed'))
                ->modifyQueryUsing(
                    fn($query) =>
                    $query->whereHas(
                        'teacherGroup',
                        fn($q) =>
                        $q->whereRaw('DATE_ADD(class_start_time, INTERVAL duration_minutes MINUTE) <= ?', [now()])
                            ->where('status', '!=', 'cancelled')
                    )
                ),

            Tab::make('missed')
                ->label(__('ms_lang.missed'))
                ->modifyQueryUsing(
                    fn($query) =>
                    $query->whereHas(
                        'teacherGroup',
                        fn($q) =>
                        $q->whereRaw('DATE_ADD(class_start_time, INTERVAL duration_minutes MINUTE) <= ?', [now()])
                            ->where('status', '!=', 'cancelled')
                    )->where('status', 'missed') // optional if you store missed status separately
                ),

            Tab::make('cancelled')
                ->label(__('ms_lang.cancelled'))
                ->modifyQueryUsing(
                    fn($query) =>
                    $query->whereHas(
                        'teacherGroup',
                        fn($q) =>
                        $q->where('status', 'cancelled')
                    )
                ),
        ];
    }
}
