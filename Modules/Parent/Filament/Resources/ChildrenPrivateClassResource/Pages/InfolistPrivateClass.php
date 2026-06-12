<?php

namespace Modules\Parent\Filament\Resources\ChildrenPrivateClassResource\Pages;

use Modules\Parent\Filament\Resources\ChildrenPrivateClassResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Infolist;

class InfolistPrivateClass extends ViewRecord
{
    protected static string $resource = ChildrenPrivateClassResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Grid::make(5)
                    ->schema([
                        Section::make(__('ms_lang.class_info'))
                            ->schema([
                                Infolists\Components\TextEntry::make('teacherGroup.teacher.name')
                                    ->label(__('ms_lang.Teacher Name')),
                                Infolists\Components\TextEntry::make('teacherGroup.title')
                                    ->label(__('ms_lang.Lesson Name')),
                                Infolists\Components\TextEntry::make('teacherGroup.class_start_time')
                                    ->label(__('ms_lang.start_time')),
                                Infolists\Components\TextEntry::make('teacherGroup.duration_minutes')
                                    ->label(__('ms_lang.duration_minutes')),
                                Infolists\Components\TextEntry::make('teacherGroup.status')
                                    ->label(__('ms_lang.status'))
                                    ->formatStateUsing(fn($state) => __('ms_lang.'. $state))
                                    ->badge(),
                            ])
                            ->columns(2)
                            ->columnSpan(3),
                        Section::make(__('ms_lang.teacher_info'))
                            ->schema([
                                Infolists\Components\TextEntry::make('teacherGroup.teacher.name')
                                    ->label(__('ms_lang.Teacher Name')),
                                Infolists\Components\TextEntry::make('teacherGroup.teacher.bio')
                                    ->label(__('ms_lang.bio')),
                            ])
                            ->columnSpan(2),
                        Section::make(__('ms_lang.attachments'))
                            ->schema([
                                Infolists\Components\TextEntry::make('Attachments')
                                    ->label(__('ms_lang.attachments'))
                                    ->columnSpanFull()
                            ])
                            ->columnSpanFull(),
                        Section::make(__('ms_lang.assignments'))
                            ->schema([
                                Infolists\Components\TextEntry::make('Attachments')
                                    ->label(__('ms_lang.assignments'))
                                    ->columnSpanFull()
                            ])
                            ->columnSpanFull()
                    ]),
            ]);
    }
}
