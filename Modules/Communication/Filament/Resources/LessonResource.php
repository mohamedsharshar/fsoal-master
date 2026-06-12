<?php

namespace Modules\Communication\Filament\Resources;

use Filament\Infolists\Components\TextEntry;
use Modules\Communication\Filament\Resources\LessonResource\Pages;
use Modules\Communication\Filament\Resources\LessonResource\RelationManagers;
use App\Models\Lesson;
use App\Models\Subject;
use App\Models\User;
use Carbon\Carbon;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Illuminate\Support\Str;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Tables\Enums\FiltersLayout as FiltersLayoutEnum;
use Filament\Tables\Filters\Filter;
use Modules\Notification\Filament\Clusters\Notification;

class LessonResource extends Resource
{
    protected static ?string $model = Lesson::class;

    // protected static ?string $navigationLabel = __('ms_lang.Lessons');
    public static function getLabel(): string
    {
        return __('ms_lang.Lessons');
    }

    public static function getNavigationLabel(): string
    {
        return __('ms_lang.Lessons');
    }
    public static function getPluralLabel(): ?string
    {
        return __('ms_lang.Lessons');
    }
  public static function getNavigationGroup(): ?string
    {
        return __('ms_lang.Subjects Management');
    }
  public static function getEloquentQuery(): Builder
{
    return parent::getEloquentQuery()
        ->orderBy('created_at', 'desc');
}
      protected static ?int $navigationSort = 3;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
           ->schema([
    TextInput::make('meeting_name')
        ->label(__('ms_lang.meeting_name'))
        ->required(),
        //->columnSpanFull(),

    // TextInput::make('meeting_id')
    //     ->label(__('ms_lang.meeting_id'))
    //         ->dehydrated(true)

    //     ->default(fn () => 'bbb-' . time() . '-' . Str::random(10))
    //     ->required()
    //     ,
        //->hidden(),

    Select::make('teacher_id')
        ->label(__('ms_lang.teacher_name'))
        ->options(User::where('role_id', 3)->pluck('name', 'id'))
        ->searchable()
        ->required()
        ->reactive()
        ->afterStateUpdated(function ($state, Set $set, Get $get) {
        $meetingId = $get('meeting_id');
        $set('teacher_link', env('APP_URL') . "/communication/bbb-links/{$meetingId}/{$state}");
    }),

    TextInput::make('moderator_pw')
        ->label(__('ms_lang.moderator_pw'))
        ->default(fn () => Str::upper(Str::random(5)))
        ->required(),

    Select::make('student_id')
        ->label(__('ms_lang.student_name'))
        ->options(User::where('role_id', 4)->pluck('name', 'id'))
        ->searchable()
        ->required()
        ->reactive()
        ->afterStateUpdated(function ($state, Set $set, Get $get) {
        $meetingId = $get('meeting_id');
        $set('student_link', env('APP_URL') . "/communication/bbb-links/{$meetingId}/{$state}");
    }),

    TextInput::make('attendee_pw') // ✅ Correct column name
        ->label(__('ms_lang.attendee_pw'))
        ->default(fn () => Str::upper(Str::random(5)))
        ->required(),

    Select::make('subject_id')
        ->label(__('ms_lang.subject_name'))
        ->options(Subject::pluck('name', 'id'))
        ->searchable()
        ->required(),

    TextInput::make('duration')
        ->label(__('ms_lang.duration'))
        ->numeric()
        ->required()
        ->default(60)
        ->required()
        ->minValue(5),



        DateTimePicker::make('start_time')
    ->label(__('ms_lang.start_time'))
    ->required()
    ->rules(['after:now']) // ✅ Must be in the future
    ->afterStateUpdated(function ($state, Set $set, Get $get) {
        $duration = (int) $get('duration');
        $end = $get('end_time');

        if ($state && $end) {
            $minEnd = Carbon::parse($state)->addMinutes($duration);
            if (Carbon::parse($end)->lt($minEnd)) {
                $set('end_time', null); // Reset end_time if it's too early
            }
        }
    }),

DateTimePicker::make('end_time')
    ->label(__('ms_lang.end_time'))
    ->required()
    ->rules(function (Get $get) {
        $start = $get('start_time');
        $duration = (int) $get('duration');

        if ($start && $duration > 0) {
            try {
                $minEnd = Carbon::parse($start)->addMinutes($duration);
                return ['after_or_equal:' . $minEnd->toDateTimeString()];
            } catch (\Exception $e) {
                return ['required'];
            }
        }

        return ['required'];
    }),




    Textarea::make('notes_from_teacher')
        ->label(__('ms_lang.notes_from_teacher'))
        ->rows(2),


    Textarea::make('notes_from_student')
        ->label(__('ms_lang.notes_from_student'))
        ->rows(2)
        ->disabled(),

 TextInput::make('max_participants')
    ->label(__('ms_lang.max_participants'))
    ->numeric()
    ->default(3)
    ->required(),

Textarea::make('welcome_message')
    ->label(__('ms_lang.welcome_message'))
    ->rows(3)
    ->placeholder(__('ms_lang.welcome_message_placeholder')),


 \Filament\Forms\Components\Toggle::make('allow_record')
    ->label(__('ms_lang.allow_record'))
    ->default(false)
    ->onColor('success')
    ->offColor('gray'),




//     Textarea::make('teacher_link')
//     ->label('Teacher Link')
//         ->dehydrated(true)

//     ->reactive()
//     ->default(function (Get $get) {
//         $meetingId = $get('meeting_id');
//         $teacherId = $get('teacher_id');
//         // Example: https://yourdomain.com/communication/meeting/{meeting_id}/teacher/{teacher_id}
//         return env('APP_URL') . "/communication/bbb-links/{$meetingId}/{$teacherId}";
//     })
//     ->rows(2),
//     //->hidden(),

// Textarea::make('student_link')
//     ->label('Student Link')
//         ->dehydrated(true)

//     ->rows(2),
    //->hidden(),



]);



    }

    public static function table(Table $table): Table
    {


        return $table
            ->columns([



                Tables\Columns\TextColumn::make('meeting_name')
                    ->label(__('ms_lang.meeting_name'))
                    ->searchable()
                    ->sortable(),




                Tables\Columns\TextColumn::make('start_time')->dateTime()
                    ->label(__('ms_lang.start_time'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('end_time')->dateTime()
                    ->label(__('ms_lang.end_time'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('duration')->suffix(' min')
                    ->label(__('ms_lang.duration'))
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('status')
                 ->label(__('ms_lang.Status'))
                 ->badge()
                  ->colors([
                      'primary' => 'scheduled',
                      'warning' => 'waiting',
                      'success' => 'live',
                      'gray'    => 'ended',
                      'danger'  => 'cancelled',
                  ])->formatStateUsing(fn ($state) => __('ms_lang.' . $state))
                  ->searchable()
                  ->sortable(),

\Filament\Tables\Columns\IconColumn::make('teacher_link')
    ->label(__('ms_lang.teacher_link'))
    ->icon(function ($record) {
        return $record->end_time > now() ? 'heroicon-o-link' : 'heroicon-o-clock';
    })
    ->color(function ($record) {
        return $record->end_time > now() ? 'success' : 'gray';
    })
    ->tooltip(function ($record) {
        return $record->end_time > now()
            ? __('ms_lang.click_to_join')
            : __('ms_lang.meeting_ended');
    })
    ->action(
        Tables\Actions\Action::make('open_teacher_link')
            ->icon('heroicon-o-arrow-top-right-on-square')
            ->hidden(fn($record) => $record->end_time <= now())
            ->url(fn($record) => $record->teacher_link)
            ->openUrlInNewTab()
    )
    ->extraAttributes(function ($record) {
            return [
            'wire:click' => $record->end_time <= now() ?
                "\$dispatch('notify', {type: 'warning', message: '".__('ms_lang.link_expired')."'})" : '',
            'style' => 'cursor: ' . ($record->end_time > now() ? 'pointer' : 'default'),
        ];
    }),



\Filament\Tables\Columns\IconColumn::make('student_link')
    ->label(__('ms_lang.student_link'))
    ->icon(function ($record) {
        return $record->end_time > now() ? 'heroicon-o-link' : 'heroicon-o-clock';
    })
    ->color(function ($record) {
        return $record->end_time > now() ? 'primary' : 'gray';
    })
    ->tooltip(function ($record) {
        return $record->end_time > now()
            ? __('ms_lang.click_to_join')
            : __('ms_lang.meeting_ended');
    })
    ->action(
        Tables\Actions\Action::make('open_student_link')
            ->icon('heroicon-o-arrow-top-right-on-square')
            ->hidden(fn($record) => $record->end_time <= now())
            ->url(fn($record) => $record->teacher_link)
            ->openUrlInNewTab()
    )
    ->extraAttributes(function ($record) {
        return [
            'wire:click' => $record->end_time <= now() ?
                "\$dispatch('notify', {type: 'warning', message: '".__('ms_lang.link_expired')."'})" : '',
            'style' => 'cursor: ' . ($record->end_time > now() ? 'pointer' : 'default'),
        ];
    })
    //->visible(fn($record) => !empty($record->student_link)),






            ])
/********************************************************************************************** */

      ->filters([
            Filter::make('search')
                ->form([
                    \Filament\Forms\Components\TextInput::make('search')
                        ->label(__('ms_lang.name')),
                ])
                ->query(function (Builder $query, array $data) {
                    if ($search = $data['search'] ?? null) {
                        $query->where(function($q) use ($search) {

                                  $q->where('meeting_name', 'like', "%$search%");

                        });
                    }
                })
                ->columnSpan(2), // Take up more space




/*********************************************************** */
   Filter::make('status')
        ->form([
            Select::make('status')
                ->label(__('ms_lang.Status'))
                ->options([
                    'scheduled' => __('ms_lang.scheduled'),
                    'waiting' => __('ms_lang.waiting'),
                    'live' => __('ms_lang.live'),
                    'ended' => __('ms_lang.ended'),
                    'cancelled' => __('ms_lang.cancelled'),
                ])
                ->searchable()
                ->placeholder(__('ms_lang.select_status')),
        ])
        ->query(function (Builder $query, array $data) {
            if ($status = $data['status'] ?? null) {
                $query->where('status', $status);
            }
        }),



/*************************************************** */




                Filter::make('created_at')
                ->form([
                    \Filament\Forms\Components\Grid::make(2) // This creates a 2-column grid
                        ->schema([
                            \Filament\Forms\Components\DatePicker::make('from')->label(__('ms_lang.from')),
                            \Filament\Forms\Components\DatePicker::make('to')->label(__('ms_lang.to')),
                        ]),
                ])
                ->query(function (Builder $query, array $data) {
                    if ($data['from'] ?? null) {
                        $query->whereDate('created_at', '>=', $data['from']);
                    }
                    if ($data['to'] ?? null) {
                        $query->whereDate('created_at', '<=', $data['to']);
                    }
                })
                ->columnSpan(3), // Take up more space

        ], layout: FiltersLayoutEnum::AboveContent)
        ->filtersFormColumns(6)
        ->filtersFormWidth('full')



/******************************************************************************************** */

            ->actions([
                Tables\Actions\ViewAction::make(),

                 Tables\Actions\Action::make(__('ms_lang.show_rates'))
                    ->label(__('ms_lang.show_rates'))
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    // ->url(fn($record) => route('filament.admin.resources.feedback.index', ['record' => $record->id]))
                   ->url(fn($record) => FeedbackResource::getUrl(name: 'index', parameters: ['record' => $record->id]))

                    ->color('info'),
                Tables\Actions\EditAction::make()
                ->visible(fn ($record) => $record->end_time > now()),
                Tables\Actions\DeleteAction::make(),

              Tables\Actions\Action::make('View Recordings')
    ->label('View Recordings')
    ->icon('heroicon-o-video-camera')
   ->url(fn ($record) => url('recordings/'.$record->meeting_id))
    //  ->url(fn ($record) => url(
    //     Filament::getCurrentPanel()->getPath() . '/recordings?lesson_id=' . $record->id
    // ))

    ->openUrlInNewTab(),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

  public static function infolist(Infolist $infolist): Infolist
{
    return $infolist
        ->schema([
            Section::make('Lesson Info')->schema([
                TextEntry::make('meeting_name')->label(__('ms_lang.meeting_name')),

                TextEntry::make('student.name')->label(__('ms_lang.student_name')),
                TextEntry::make('teacher.name')->label(__('ms_lang.teacher_name')),
                TextEntry::make('subject.name')->label(__('ms_lang.subject_name')),

                TextEntry::make('start_time')->label(__('ms_lang.start_time')),
                TextEntry::make('end_time')->label(__('ms_lang.end_time')),
                TextEntry::make('duration')->label(__('ms_lang.duration')),

                TextEntry::make('status')->label(__('ms_lang.Status')),

                TextEntry::make('notes_from_student')->label(__('ms_lang.notes_from_student')),
                TextEntry::make('notes_from_teacher')->label(__('ms_lang.notes_from_teacher')),
            ])->columns(2),
        ]);


    }


    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    public function getHeaderActions(): array
    {
        return []; // يمنع زر الإضافة من الظهور
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLessons::route('/'),
            'create' => Pages\CreateLesson::route('/create'),
            'edit' => Pages\EditLesson::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['status', 'notes_from_student'];
    }
}
