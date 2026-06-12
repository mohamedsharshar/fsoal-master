<?php

namespace Modules\Parent\Filament\Resources\ChildResource\Pages;

use App\Models\User;
use Modules\Parent\Filament\Resources\ChildResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;
use Filament\Resources\Components\Tab;

class ListChildren extends ListRecords
{
    protected static string $resource = ChildResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                // ->visible(getSettings()->max_children_for_parent >= Auth::user()->children()->count())
                ->disabled(getSettings()->max_children_for_parent < Auth::user()->children()->count())
                ->label(getSettings()->max_children_for_parent < Auth::user()->children()->count() ? __('ms_lang.max_children_reached') : __('ms_lang.add_child')),
        ];
    }

    public function getSubNavigation(): array
    {
        if (filled($cluster = static::getCluster())) {
            return $this->generateNavigationItems($cluster::getClusteredComponents());
        }

        return [];
    }

    public function getTabs(): array
    {
        return [
            'Active'    => Tab::make('active')
                            ->label(__('ms_lang.active'))
                            ->modifyQueryUsing(fn($query) => $query->whereNot('status', 'suspended'))
                            ->badge(User::query()->where('parent_id', Auth::id())->whereNot('status', 'suspended')->count()),
            'Suspended' => Tab::make('suspended')
                            ->label(__('ms_lang.archived'))
                            ->modifyQueryUsing(fn($query) => $query->where('status', 'suspended'))
                            ->badge(User::query()->where('parent_id', Auth::id())->where('status', 'suspended')->count()),
            'All'       => Tab::make('all')
                            ->label(__('ms_lang.all'))
                            ->modifyQueryUsing(fn($query) => $query)
                            ->badge(User::query()->where('parent_id', Auth::id())->count()),
        ];
    }
}
