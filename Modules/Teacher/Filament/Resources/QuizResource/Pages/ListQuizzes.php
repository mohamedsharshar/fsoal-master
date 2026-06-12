<?php

namespace Modules\Teacher\Filament\Resources\QuizResource\Pages;

use App\Models\Quiz;
use Modules\Teacher\Filament\Resources\QuizResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Contracts\Database\Eloquent\Builder;

class ListQuizzes extends ListRecords
{
    protected static string $resource = QuizResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make(__('ms_lang.all')),
            'draft' => Tab::make(__('ms_lang.drafts'))
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', Quiz::STATUS_DRAFT)->whereNull('archived_at')),
            'published' => Tab::make(__('ms_lang.published'))
                ->modifyQueryUsing(fn(Builder $query) => $query->whereNot('status', Quiz::STATUS_DRAFT)->whereNull('archived_at')),
            'archived' => Tab::make(__('ms_lang.archived'))
                ->modifyQueryUsing(fn(Builder $query) => $query->whereNotNull('archived_at')),
        ];
    }
}
