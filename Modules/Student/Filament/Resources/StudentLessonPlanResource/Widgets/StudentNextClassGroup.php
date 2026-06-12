<?php

namespace Modules\Student\Filament\Resources\StudentLessonPlanResource\Widgets;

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
use Illuminate\Support\Facades\Auth;

class StudentNextClassGroup extends BaseWidget
{
    // protected static bool $isLazy = false;
    public function table(Table $table): Table
    {
        $now = now();
        $currentClass = TeacherGroup::query()
            ->with(['subject', 'teacher'])
            ->whereIn('type', ['class', 'private'])
            ->whereHas(
                'enrollments',
                fn($q) =>
                $q->where('student_id', Auth::id())
            )
            ->where('class_start_time', '<=', $now)
            ->whereRaw('DATE_ADD(class_start_time, INTERVAL duration_minutes MINUTE) > ?', [$now])
            ->orderBy('class_start_time')
            ->limit(1);
        if (! $currentClass->count()) {
            $query = TeacherGroup::query()
                ->with(['subject', 'teacher'])
                ->whereIn('type', ['class', 'private'])
                ->whereHas(
                    'enrollments',
                    fn($q) =>
                    $q->where('student_id', Auth::id())
                )
                ->where('class_start_time', '>', $now)
                ->orderBy('class_start_time')
                ->limit(1);
        } else {
            $query = $currentClass;
        };

        // dd($query->get())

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
                            ImageColumn::make('teacher.img')
                                // ->state(fn($record) => img_chk_exist(optional($record->teacher)->img))
                                ->size(50)
                                ->grow(false),

                            TextColumn::make('teacher.name')
                                ->grow(false)
                                ->weight(FontWeight::Bold),

                            TextColumn::make('title')
                                ->label(__('ms_lang.subject'))
                                ->grow(false)
                                ->weight(FontWeight::SemiBold),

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
                                        . $record->teacher->name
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
                            ->url(fn($record) => $record->student_link . '/' . $record->teacher_id)
                            ->color('white')
                            ->action(function () {})
                            ->disabled(fn($record) => now() <= parseDate($record->class_start_time)),
                    ])
                        ->grow(false)
                ])
            ])
            ->emptyStateHeading(__('ms_lang.no_coming_lessons'))
            ->paginated(false)
            ->heading(false)
            ->contentGrid([1]);
    }
}
