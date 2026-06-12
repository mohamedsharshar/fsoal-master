<?php

namespace Modules\Teacher\Filament\Resources\LessonPlanResource\Pages;

use App\Models\LessonPlan;
use App\Models\Quiz;
use App\Models\TeacherGroup;
use App\Models\UserCurriculumSubject;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Enums\FiltersLayout;
use Modules\Teacher\Filament\Resources\LessonPlanResource;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Get;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ListLessonPlans extends ListRecords
{
    protected static string $resource = LessonPlanResource::class;

    public $quizSearch = '';
    public $selectedQuizzes = [];
    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
            CreateAction::make()
                ->label(__('ms_lang.create_lesson_plan'))
                ->modalHeading(__('ms_lang.create_lesson_plan'))
                ->modalDescription(__('ms_lang.create_organized_plan'))
                ->size('lg')
                ->form($this->getCreateFormSchema())
                ->modalSubmitActionLabel(__('ms_lang.save_and_publish'))
                ->modalSubmitAction(
                    Action::make('save_and_publish')
                        ->label(__('ms_lang.save_and_publish'))
                        ->color('primary')
                        // ->icon('heroicon-o-check-circle')
                        ->extraAttributes(['class' => 'flex-1'])
                        ->submit('create')
                )
                ->extraModalFooterActions([
                    Action::make('save_as_draft')
                        ->label(__('ms_lang.save_as_draft'))
                        ->color('gray')
                        // ->icon('heroicon-o-document-text')
                        ->extraAttributes(['class' => 'flex-1'])
                        ->action(function (array $data, CreateAction $action) {
                            $data['teacher_id'] = Auth::id();
                            $data['version'] = 1;
                            $data['status'] = 'draft';

                            $record = static::getModel()::create($data);

                            Notification::make()
                                ->success()
                                ->title(__('ms_lang.lesson_plan_created'))
                                ->body(__('ms_lang.lesson_plan_created_body'))
                                ->send();

                            $action->success();
                            $action->halt();
                        })
                ])
                ->modalCancelAction(false)
                ->cancelParentActions()
                ->mutateFormDataUsing(function (array $data): array {
                    $data['teacher_id'] = Auth::id();
                    $data['version'] = 1;
                    $data['status'] = 'published';
                    return $data;
                })
                ->successNotificationTitle(__('ms_lang.lesson_plan_created'))
                ->createAnother(false),
        ];
    }

    protected function getCreateFormSchema(): array
    {
        return [
            Section::make('')
                ->schema([
                    TextInput::make('title.ar')
                        ->label(__('ms_lang.lesson_title'))
                        ->required()
                        ->maxLength(255)
                        ->extraInputAttributes(['style' => 'text-align: right; direction: rtl;'])
                        ->placeholder(__('ms_lang.title_ar_placeholder')),

                    Select::make('subject_id')
                        ->label(__('ms_lang.subject'))
                        ->options(function () {
                            return UserCurriculumSubject::where('user_id', auth()->id())
                                ->with('subject')
                                ->get()
                                ->filter(fn($item) => $item->subject && $item->subject->name)
                                ->pluck('subject.name', 'subject.id')
                                ->unique();
                        })
                        ->live()
                        ->required()
                        ->searchable()
                        ->preload(),

                    Select::make('level_id')
                        ->label(__('ms_lang.stage'))
                        ->options(function () {
                            return UserCurriculumSubject::where('user_id', auth()->id())
                                ->with('stage')
                                ->get()
                                ->filter(fn($item) => $item->stage && $item->stage->name)
                                ->pluck('stage.name', 'stage.id')
                                ->unique();
                        })
                        ->searchable()
                        ->preload(),

                    Select::make('curriculum_id')
                        ->label(__('ms_lang.curriculum'))
                        ->live()
                        ->options(function () {
                            return UserCurriculumSubject::where('user_id', auth()->id())
                                ->with('curriculum')
                                ->get()
                                ->filter(fn($item) => $item->curriculum && $item->curriculum->name)
                                ->pluck('curriculum.name', 'curriculum.id')
                                ->unique();
                        })
                        ->searchable()
                        ->required(),

                    Select::make('lang')
                        ->label(__('ms_lang.language'))
                        ->live()
                        ->options([
                            'en' => __('ms_lang.english'),
                            'ar' => __('ms_lang.arabic'),
                        ])
                        ->required()
                        ->default('en'),

                    RichEditor::make('objectives.ar')
                        ->label(__('ms_lang.lesson_description'))
                        ->maxLength(1000)
                        ->extraInputAttributes(['style' => 'text-align: right; direction: rtl;'])
                        ->placeholder(__('ms_lang.objectives_placeholder')),

                    FileUpload::make('file_path')
                        ->label(__('ms_lang.source_file'))
                        ->required()
                        ->multiple(),

                    ViewField::make('homework_id')
                        ->label(__('ms_lang.homeworks'))
                        ->view('teacher::filament.forms.lesson-plans-quizzes-list')
                        ->columnSpanFull()
                        ->viewData(fn(Get $get) => [
                            'get' => $get,
                            'quizzes' => Quiz::where('teacher_id', Auth::id())
                                ->where('subject_id', $get('subject_id'))
                                ->when($this->quizSearch, fn($q) => $q->where('title', 'like', "%$this->quizSearch%"))
                                ->get(),
                        ]),

                ])
                ->columns(1)
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make(__('ms_lang.all_lessons')),

            // 'upcoming' => Tab::make(__('ms_lang.upcoming'))
            //     ->modifyQueryUsing(fn (Builder $query) => $query->where('lesson_date', '>=', now())),

            'drafts' => Tab::make(__('ms_lang.drafts'))
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'draft')),
            // ->badge(fn () => static::getResource()::getEloquentQuery()->where('status', 'draft')->count()),

            // 'published' => Tab::make(__('ms_lang.published'))
            //     ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'published')),

            // 'templates' => Tab::make(__('ms_lang.templates'))
            //     ->modifyQueryUsing(fn (Builder $query) => $query->where('is_template', true)->where('status', '!=', 'archived')),

            // 'shared' => Tab::make(__('ms_lang.shared'))
            //     ->modifyQueryUsing(fn (Builder $query) => $query->where('is_shared', true)->where('status', '!=', 'archived')),

            'archived' => Tab::make(__('ms_lang.archived'))
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'archived')),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                static::getModel()::query()->where('teacher_id', auth()->id())
            )
            ->contentGrid([
                'md' => 1,
                'xl' => 1,
            ])
            ->columns([
                // Stack::make([
                Split::make([
                    Tables\Columns\TextColumn::make('title')
                        ->searchable()
                        ->size('lg')
                        ->weight(FontWeight::Bold)
                        ->extraAttributes(['class' => 'text-right'])
                        ->formatStateUsing(fn($record) => is_array($record->title)
                            ? ($record->title[app()->getLocale()] ?? $record->title['ar'])
                            : $record->title),
                ])->extraAttributes(['class' => 'mb-4']),

                // Tables\Columns\TextColumn::make('objectives')
                //     ->label(__('ms_lang.learning_objectives'))
                //     ->limit(100)
                //     ->wrap()
                //     ->extraAttributes(['class' => 'text-sm text-gray-600 text-right leading-relaxed mb-4'])
                //     ->formatStateUsing(fn($record) => is_array($record->objectives)
                //         ? ($record->objectives[app()->getLocale()] ?? $record->objectives['ar'])
                //         : $record->objectives)
                //     ->html(),

                Tables\Columns\TextColumn::make('objectives')
                    ->label(__('ms_lang.learning_objectives'))
                    ->limit(100)
                    ->wrap()
                    ->extraAttributes(['class' => 'text-sm text-gray-600 text-right leading-relaxed mb-4'])
                    ->formatStateUsing(function ($record) {
                        if (is_array($record->objectives)) {
                            $locale = app()->getLocale();
                            return $record->objectives[$locale]
                                ?? ($record->objectives['ar'] ?? '')
                                ?? '';
                        }
                        return $record->objectives ?? '';
                    })
                    ->html(),

                // Split::make([
                //     Tables\Columns\TextColumn::make('lesson_date')
                //         ->label(__('ms_lang.date_time'))
                //         ->dateTime('M d, Y H:i')
                //         ->size('sm')
                //         ->color('black')
                //         ->weight(FontWeight::Bold)
                //         ->extraAttributes(['class' => 'text-left']),
                // ]),
                // ])
                // ->extraAttributes(['class' => 'p-6 bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow duration-200 min-h-[280px] flex flex-col']),
            ])
            ->filtersFormColumns(4)
            ->filters([
                Tables\Filters\SelectFilter::make('subject_id')
                    ->label(__('ms_lang.subject'))
                    ->placeholder(__('ms_lang.all_subjects'))
                    ->options(function () {
                        return UserCurriculumSubject::where('user_id', auth()->id())
                            ->with('subject')
                            ->get()
                            ->filter(fn($item) => $item->subject && $item->subject->name)
                            ->pluck('subject.name', 'subject.id')
                            ->unique();
                    })
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('level_id')
                    ->label(__('ms_lang.stage'))
                    ->placeholder(__('ms_lang.all_stages'))
                    ->options(function () {
                        return UserCurriculumSubject::where('user_id', auth()->id())
                            ->with('stage')
                            ->get()
                            ->filter(fn($item) => $item->stage && $item->stage->name)
                            ->pluck('stage.name', 'stage.id')
                            ->unique();
                    })
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('curriculum_id')
                    ->label(__('ms_lang.curriculum'))
                    ->searchable()
                    ->placeholder(__('ms_lang.all_curricula'))
                    ->options(function () {
                        return UserCurriculumSubject::where('user_id', auth()->id())
                            ->with('curriculum')
                            ->get()
                            ->filter(fn($item) => $item->curriculum && $item->curriculum->name)
                            ->pluck('curriculum.name', 'curriculum.id')
                            ->unique();
                    }),

                Tables\Filters\Filter::make('lesson_date')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label(__('ms_lang.lesson_from_date'))
                            ->placeholder(__('ms_lang.select_date')),
                    ])
                    ->label(__('ms_lang.lesson_date'))
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['from'],
                            fn(Builder $query, $date): Builder => $query->whereDate('lesson_date', '>=', $date),
                        );
                    }),
            ], FiltersLayout::AboveContent)
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make()
                        ->form($this->getCreateFormSchema())
                        ->modalSubmitActionLabel(__('ms_lang.save_and_publish'))
                        ->size('lg')
                        ->form($this->getCreateFormSchema())
                        ->modalSubmitAction(
                            Action::make('save_and_publish')
                                ->label(__('ms_lang.save_and_publish'))
                                ->color('primary')
                                // ->icon('heroicon-o-check-circle')
                                ->extraAttributes(['class' => 'flex-1'])
                                ->submit('create')
                        )
                        ->extraModalFooterActions([
                            Action::make('save_as_draft')
                                ->label(__('ms_lang.save_as_draft'))
                                ->color('gray')
                                ->visible(fn(LessonPlan $record) => $record->status =='draft')
                                // ->icon('heroicon-o-document-text')
                                ->extraAttributes(['class' => 'flex-1'])
                                ->action(function (array $data, CreateAction $action) {
                                    $data['teacher_id'] = Auth::id();
                                    $data['version'] = 1;
                                    $data['status'] = 'draft';

                                    $record = static::getModel()::create($data);

                                    Notification::make()
                                        ->success()
                                        ->title(__('ms_lang.lesson_plan_created'))
                                        ->body(__('ms_lang.lesson_plan_created_body'))
                                        ->send();

                                    $action->success();
                                    $action->halt();
                                })
                        ])
                        ->modalCancelAction(false)
                        ->cancelParentActions()
                        ->mutateFormDataUsing(function (array $data): array {
                            $data['teacher_id'] = Auth::id();
                            $data['version'] = 1;
                            $data['status'] = 'published';
                            return $data;
                        })
                        ->successNotificationTitle(__('ms_lang.lesson_plan_created'))
                        ->visible(
                            fn(LessonPlan $record): bool =>
                            $record->status === 'published' &&
                                $record->teacher_id === auth()->id()
                        )
                        ->after(function ($record, $livewire) {
                            $livewire->dispatch('record-updated-successfully');
                        }),

                    Tables\Actions\Action::make('archive')
                        ->label(__('ms_lang.archive'))
                        ->icon('')
                        ->color('')
                        ->visible(
                            fn(LessonPlan $record): bool =>
                            $record->status === 'published' &&
                                $record->teacher_id === auth()->id()
                        )
                        ->modalContent(function (LessonPlan $record) {
                            $title = is_array($record->title) ?
                                ($record->title[app()->getLocale()] ?? $record->title['en']) :
                                $record->title;

                            return view('filament.components.confirmation-modal', [
                                'heading' => __('ms_lang.archive_lesson'),
                                'message' => __('ms_lang.archive_lesson_message'),
                                'confirmText' => __('ms_lang.confirm_archive'),
                                'cancelText' => __('ms_lang.cancel_archive'),
                                'iconColor' => 'warning',
                                'confirmColor' => 'warning',
                            ]);
                        })
                        ->modalWidth('lg')
                        ->modalSubmitAction(false)
                        ->modalCancelAction(false)
                        ->action(function (LessonPlan $record, $livewire) {
                            $record->update([
                                'status' => 'archived',
                                'archived_at' => now(),
                                'archived_by' => auth()->id(),
                            ]);

                            $livewire->dispatch('record-archived-successfully');
                        }),

                    Tables\Actions\Action::make('unarchive')
                        ->label(__('ms_lang.unarchive'))
                        ->icon('')
                        ->color('')
                        ->visible(
                            fn(LessonPlan $record): bool =>
                            $record->status === 'archived' &&
                                $record->teacher_id === auth()->id()
                        )
                        ->modalContent(function (LessonPlan $record) {
                            $title = is_array($record->title) ?
                                ($record->title[app()->getLocale()] ?? $record->title['en']) :
                                $record->title;

                            return view('filament.components.confirmation-modal', [
                                'heading' => __('ms_lang.unarchive_lesson'),
                                'message' => __('ms_lang.unarchive_lesson_message'),
                                'confirmText' => __('ms_lang.confirm_unarchive'),
                                'cancelText' => __('ms_lang.cancel_unarchive'),
                                'iconColor' => 'success',
                                'confirmColor' => 'success',
                            ]);
                        })
                        ->modalWidth('lg')
                        ->modalSubmitAction(false)
                        ->modalCancelAction(false)
                        ->action(function (LessonPlan $record, $livewire) {
                            $record->update([
                                'status' => 'published',
                                'archived_at' => null,
                                'archived_by' => null,
                            ]);

                            $livewire->dispatch('record-unarchived-successfully');
                        }),

                    Tables\Actions\Action::make('delete')
                        ->label(__('ms_lang.delete'))
                        ->color('')
                        ->visible(
                            fn(LessonPlan $record): bool => ($record->status === 'draft' || $record->status === 'published') &&
                                $record->teacher_id === auth()->id() &&
                                !$record->hasClassAttachments()
                        )
                        ->modalContent(function (LessonPlan $record) {
                            $title = is_array($record->title) ?
                                ($record->title[app()->getLocale()] ?? $record->title['en']) :
                                $record->title;

                            return view('teacher::filament.experiences.delete-modal', [
                                'record' => $record,
                                'heading' => __('ms_lang.confirm_delete'),
                                'message' => __('ms_lang.delete_lesson_confirmation'),
                                'confirmText' => __('ms_lang.confirm_delete'),
                                'cancelText' => __('ms_lang.cancel_delete'),
                            ]);
                        })
                        ->modalWidth('lg')
                        ->modalSubmitAction(
                            fn($action) => $action
                                ->label(__('ms_lang.confirm_delete'))
                                ->color('danger')
                                ->extraAttributes(['class' => 'mx-1'])
                        )
                        ->modalCancelAction(
                            fn($action) => $action
                                ->label(__('ms_lang.cancel_delete'))
                                ->extraAttributes(['class' => 'mx-1'])
                        )
                        ->action(function (LessonPlan $record, $livewire) {
                            $record->delete();
                            $livewire->dispatch('record-deleted-successfully');
                        }),
                ])->extraAttributes([
                    'class' => 'action_group'
                ])
            ])
            ->defaultSort('lesson_date', 'desc')
            ->poll('30s')
            ->persistFiltersInSession()
            ->persistSortInSession()
            ->emptyState(view('filament.components.empty-state-custom'));
    }
}
