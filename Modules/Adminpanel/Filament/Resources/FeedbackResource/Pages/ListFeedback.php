<?php

namespace Modules\Adminpanel\Filament\Resources\FeedbackResource\Pages;

use Modules\Adminpanel\Filament\Resources\FeedbackResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Modules\Admin\Filament\Resources\LessonResource;

class ListFeedback extends ListRecords
{
    protected static string $resource = FeedbackResource::class;

    protected function getHeaderActions(): array
    {
        return [
               Action::make('back')
                ->label(__('ms_lang.back_to_list'))
                ->icon('heroicon-o-arrow-left')
                ->url(fn () => LessonResource::getUrl('index'))  // ⬅️ إلى صفحة دروس
                ->color('gray'),
            // Actions\CreateAction::make(),
        ];
    }
}
