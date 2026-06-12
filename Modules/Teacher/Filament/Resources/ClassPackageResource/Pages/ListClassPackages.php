<?php

namespace Modules\Teacher\Filament\Resources\ClassPackageResource\Pages;

use Modules\Teacher\Filament\Resources\ClassPackageResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Modules\Teacher\Filament\Resources\TeacherGroupsResource;

class ListClassPackages extends ListRecords
{
    protected static string $resource = ClassPackageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            Actions\Action::make('create_class')
                ->label(__('ms_lang.add_class_group'))
                ->url(TeacherGroupsResource::getUrl('create'))
                ->color('primary'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make(__('ms_lang.all_classes')),
            'draft' => Tab::make(__('ms_lang.drafts'))
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'draft')),
            'completed' => Tab::make(__('ms_lang.completed'))
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'completed')),
            'cancelled' => Tab::make(__('ms_lang.cancelled'))
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'cancelled')),
        ];
    }

     public function getDefaultTab(): ?string
    {
        return 'all';
    }
}
