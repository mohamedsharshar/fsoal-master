<?php

namespace Modules\Teacher\Filament\Resources\TeacherGroupsResource\Widgets;

use App\Models\TeacherGroup;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\App;

class TeacherNextClassGroup extends BaseWidget
{
    // protected static bool $isLazy = false;
    public function table(Table $table): Table
    {

        $lastSession = TeacherGroup::latest()
            ->where('type', 'class')
            ->whereDate('class_start_time', '<=', now())
            ->limit(1)
            ->first();

        $lastSessionEndTime = $lastSession ? parseDate($lastSession->class_start_time)?->addMinutes($lastSession->duration_minutes) : now();

        $query = TeacherGroup::query()
            ->where('type', 'class')
            ->whereDate('class_start_time', '>=', $lastSessionEndTime)
            ->orderBy('created_at')
            ->limit(1);

        return $table
            ->query(
                $query
            )
            ->columns([
                Split::make([
                    IconColumn::make('icon')
                        ->icon('heroicon-o-play-circle')
                        ->state('heroicon-o-play-circle')
                        ->color('primary')
                        ->size('3xl')
                        ->extraAttributes([
                            'style' => 'width: 53.27px; height: 53.27px;'
                        ])->grow(false),
                    Stack::make([
                        Split::make([
                            ImageColumn::make('teacher_image')
                                ->state(fn($record) => img_chk_exist($record->teacher->img))
                                ->size(50)
                                ->grow(false),

                            TextColumn::make('teacher.name')
                                ->grow(false)
                                ->weight(FontWeight::Bold),

                        ]),

                        Split::make([
                            TextColumn::make('next_session')
                                ->extraAttributes([
                                    'style' => App::isLocale('ar') ? 'direction: rtl;' : 'direction: ltr',
                                    'calss' => 'mt-2',
                                ])
                                ->state(
                                    fn($record) => __('ms_lang.next_session')
                                        . ': '
                                        . parseDate($record->class_start_time)?->translatedFormat('M d,')
                                        . ' '
                                        . __('ms_lang.in')
                                        . ' '
                                        . parseDate($record->class_start_time)?->translatedFormat('H:i')
                                        . ' '
                                        . __('ms_lang.with')
                                        . ': '
                                        . $record->enrollments->first()?->student->name
                                )
                        ]),
                    ]),

                    Split::make([
                        TextColumn::make('actions')
                            // ->label(__('ms_lang.enter_the_session'))
                            ->state(__('ms_lang.enter_class'))
                            ->weight(FontWeight::Bold)
                            ->extraAttributes([
                                'style' => 'color: #7a57d9; border: solid 2px #7a57d9; border-radius: 8px;',
                                'class' => 'fi-btn fi-btn-outlined fi-color-primary relative grid-flow-col items-center justify-center font-semibold outline-none transition duration-75 focus-visible:ring-2 rounded-lg fi-color-custom fi-btn-color-primary fi-color-primary fi-size-md fi-btn-size-md gap-1.5 px-3 py-2 text-sm inline-grid shadow-sm bg-custom-600 text-white hover:bg-custom-500 focus-visible:ring-custom-500/50 dark:bg-custom-500 dark:hover:bg-custom-400 dark:focus-visible:ring-custom-400/50 fi-ac-action fi-ac-btn-action'
                            ])
                            ->color('white')
                            ->action(function () {})
                            ->disabled(fn($record) => now() <= parseDate($record->class_start_time)),
                    ])
                        ->grow(false)
                ])
            ])
            ->emptyStateHeading(__('ms_lang.no_coming_class_group'))
            ->paginated(false)
            ->heading(false)
            ->contentGrid([1]);
    }
}
