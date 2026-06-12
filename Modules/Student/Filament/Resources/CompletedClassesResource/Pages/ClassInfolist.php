<?php

namespace Modules\Student\Filament\Resources\CompletedClassesResource\Pages;

use Modules\Student\Filament\Resources\CompletedClassesResource;
use Filament\Actions;
use Filament\Forms\Components\Section;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ClassInfolist extends ViewRecord
{
    protected static string $resource = CompletedClassesResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make(__('ms_lang.package_info'))
                    ->schema([
                        TextEntry::make('title.en')->label(__('ms_lang.title_en')),
                        TextEntry::make('title.ar')->label(__('ms_lang.title_ar')),
                        TextEntry::make('teacher.name')->label(__('ms_lang.teacher')),
                        TextEntry::make('subject.name')->label(__('ms_lang.subject')),
                        TextEntry::make('stage.name')->label(__('ms_lang.grade_level')),
                        ImageEntry::make('banner_path')->label(__('ms_lang.banner')),
                        TextEntry::make('language')->label(__('ms_lang.language'))
                            ->formatStateUsing(fn($state) => $state === 'ar' ? __('ms_lang.arabic') : __('ms_lang.english')),
                        TextEntry::make('start_date')->date()->label(__('ms_lang.start_date')),
                        TextEntry::make('end_date')->date()->label(__('ms_lang.end_date')),
                        TextEntry::make('price_per_student')->numeric()->label(__('ms_lang.price_per_student')),
                        TextEntry::make('duration_minutes')->numeric()->label(__('ms_lang.duration')),
                        TextEntry::make('capacity')->numeric()->label(__('ms_lang.capacity')),
                    ])
                    ->columns(2),

                Section::make(__('ms_lang.add_classes'))
                    ->schema([
                        RepeatableEntry::make('classes')
                            ->schema([
                                TextEntry::make('title.en')->label(__('ms_lang.class_title_en')),
                                TextEntry::make('title.ar')->label(__('ms_lang.class_title_ar')),
                                ImageEntry::make('banner_path')->label(__('ms_lang.banner')),
                                TextEntry::make('subject.name')->label(__('ms_lang.subject')),
                                TextEntry::make('curriculum.name')->label(__('ms_lang.curriculum')),
                                TextEntry::make('stage.name')->label(__('ms_lang.grade_level')),
                                TextEntry::make('language')->label(__('ms_lang.language')),
                                TextEntry::make('duration_minutes')->label(__('ms_lang.duration_minutes')),
                                TextEntry::make('capacity')->label(__('ms_lang.maximum_capacity')),
                                TextEntry::make('short_description.en')
                                    ->label(__('ms_lang.short_description_en'))
                                    ->html(),
                                TextEntry::make('short_description.ar')
                                    ->label(__('ms_lang.short_description_ar'))
                                    ->html(),
                            ])
                            ->columns(2),
                    ]),

                Section::make(__('ms_lang.preview'))
                    ->schema([
                        // you can even embed your custom preview blade here if needed
                        TextEntry::make('status')->label(__('ms_lang.status')),
                    ]),
            ]);
    }
}
