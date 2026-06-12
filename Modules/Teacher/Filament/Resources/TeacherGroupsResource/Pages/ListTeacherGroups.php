<?php

namespace Modules\Teacher\Filament\Resources\TeacherGroupsResource\Pages;

use Modules\Teacher\Filament\Resources\TeacherGroupsResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Modules\Teacher\Filament\Resources\TeacherGroupsResource\Widgets\TeacherNextClassGroup;

class ListTeacherGroups extends ListRecords
{
    protected static string $resource = TeacherGroupsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            TeacherNextClassGroup::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 1;
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make(__('ms_lang.all_classes')),
            'draft' => Tab::make(__('ms_lang.drafts'))
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'draft')),
            // 'published' => Tab::make(__('ms_lang.published'))
            //     ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'published')),
            // 'upcoming' => Tab::make(__('ms_lang.upcoming'))
            //     ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'upcoming')),
            'completed' => Tab::make(__('ms_lang.completed'))
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'completed')),
            'cancelled' => Tab::make(__('ms_lang.cancelled'))
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'cancelled')),
        ];
    }

    public function mount(): void
    {
        abort(404);
        
        $this->authorizeAccess();

        $this->loadDefaultActiveTab();
    }
}