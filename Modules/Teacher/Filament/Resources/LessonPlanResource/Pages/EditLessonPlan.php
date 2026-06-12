<?php

namespace Modules\Teacher\Filament\Resources\LessonPlanResource\Pages;

use App\Models\LessonPlan;
use App\Models\Quiz;
use App\Models\UserCurriculumSubject;
use Filament\Forms\Components\Placeholder;
use Illuminate\Support\HtmlString;
use Modules\Teacher\Filament\Resources\LessonPlanResource;
use Filament\Actions;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ViewField;

class EditLessonPlan extends EditRecord
{
    protected static string $resource = LessonPlanResource::class;
    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),

            // Actions\Action::make('duplicate')
            //     ->label(__('ms_lang.duplicate'))
            //     ->icon('heroicon-o-document-duplicate')
            //     ->color('gray')
            //     ->action(function () {
            //         $newPlan = $this->getRecord()->replicate();
            //         $newPlan->title = $this->getRecord()->title . ' (' . __('ms_lang.copy') . ')';
            //         $newPlan->status = 'draft';
            //         $newPlan->is_shared = false;
            //         $newPlan->lesson_date = null;
            //         $newPlan->session_id = null;
            //         $newPlan->version = 1;
            //         $newPlan->original_template_id = $this->getRecord()->is_template ? $this->getRecord()->id : null;
            //         $newPlan->save();

            //         Notification::make()
            //             ->title(__('ms_lang.duplicate_success'))
            //             ->success()
            //             ->send();

            //         return redirect(static::getUrl('edit', ['record' => $newPlan]));
            //     }),

            Actions\Action::make('save_as_template')
                ->label(__('ms_lang.save_as_template'))
                ->icon('heroicon-o-bookmark')
                ->color('info')
                ->visible(fn() => !$this->getRecord()->is_template)
                ->requiresConfirmation()
                ->modalHeading(__('ms_lang.save_as_template'))
                ->modalDescription(__('ms_lang.template_modal_description'))
                ->action(function () {
                    $this->getRecord()->update(['is_template' => true]);

                    Notification::make()
                        ->title(__('ms_lang.template_save_success'))
                        ->success()
                        ->send();
                }),

            Actions\Action::make('toggle_share')
                ->label(fn() => $this->getRecord()->is_shared ? __('ms_lang.unshare') : __('ms_lang.share_with_students'))
                ->icon(fn() => $this->getRecord()->is_shared ? 'heroicon-o-eye-slash' : 'heroicon-o-eye')
                ->color(fn() => $this->getRecord()->is_shared ? 'warning' : 'success')
                ->action(function () {
                    $this->getRecord()->update(['is_shared' => !$this->getRecord()->is_shared]);

                    Notification::make()
                        ->title($this->getRecord()->is_shared ? __('ms_lang.share_success') : __('ms_lang.unshare_success'))
                        ->success()
                        ->send();
                }),

            Actions\DeleteAction::make()
                ->visible(
                    fn(LessonPlan $record): bool =>
                    $record->status === 'draft' &&
                        $record->teacher_id === auth()->id() &&
                        !$record->hasClassAttachments()
                )
                ->form(function (LessonPlan $record) {
                    return [
                        Placeholder::make(__('ms_lang.confirmation'))
                            ->content(function () use ($record) {
                                $title = is_array($record->title) ? ($record->title[app()->getLocale()] ?? $record->title['en']) : $record->title;

                                return new HtmlString('
                                    <div class="space-y-4">
                                        <div class="flex items-center space-x-3">
                                            <div class="flex-shrink-0">
                                                <svg class="h-8 w-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                                </svg>
                                            </div>
                                            <div class="flex-1">
                                                <h3 class="text-lg font-medium text-gray-900">' . __('ms_lang.delete_confirmation') . '</h3>
                                            </div>
                                        </div>

                                        <p class="text-sm text-gray-600">' . __('ms_lang.delete_lesson_plan_base_message') . '</p>

                                        <div class="bg-gray-50 rounded-lg p-4">
                                            <dl class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                                <div>
                                                    <dt class="text-sm font-medium text-gray-500">' . __('ms_lang.title') . '</dt>
                                                    <dd class="text-sm text-gray-900">' . e($title) . '</dd>
                                                </div>
                                                <div>
                                                    <dt class="text-sm font-medium text-gray-500">' . __('ms_lang.subject') . '</dt>
                                                    <dd class="text-sm text-gray-900">' . e($record->subject?->name ?? __('ms_lang.not_specified')) . '</dd>
                                                </div>
                                                <div>
                                                    <dt class="text-sm font-medium text-gray-500">' . __('ms_lang.level') . '</dt>
                                                    <dd class="text-sm text-gray-900">' . e($record->level?->name ?? __('ms_lang.not_specified')) . '</dd>
                                                </div>
                                                <div>
                                                    <dt class="text-sm font-medium text-gray-500">' . __('ms_lang.last_edited') . '</dt>
                                                    <dd class="text-sm text-gray-900">' . $record->updated_at->format('M d, Y H:i') . '</dd>
                                                </div>
                                            </dl>
                                        </div>

                                        <p class="text-sm text-red-600 font-medium">' . __('ms_lang.this_action_cannot_be_undone') . '</p>
                                    </div>
                                ');
                            })
                    ];
                })
                ->modalSubmitActionLabel(__('ms_lang.yes_delete'))
                ->modalCancelActionLabel(__('ms_lang.cancel'))
                ->successNotification(
                    Notification::make()
                        ->title(__('ms_lang.draft_deleted_success'))
                        ->success()
                )
                ->before(function (LessonPlan $record, Actions\DeleteAction $action) {
                    if ($record->hasClassAttachments()) {
                        Notification::make()
                            ->title(__('ms_lang.cannot_delete_attached'))
                            ->danger()
                            ->send();
                        $action->cancel();
                    }

                    if ($record->teacher_id !== auth()->id()) {
                        Notification::make()
                            ->title(__('ms_lang.unauthorized_delete'))
                            ->danger()
                            ->send();
                        $action->cancel();
                    }
                }),
        ];
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title(__('ms_lang.lesson_plan_updated'))
            ->body(__('ms_lang.lesson_plan_updated_body'));
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $currentStatus = $this->getRecord()->status;
        $newStatus = $data['status'] ?? $currentStatus;
        // dd($currentStatus);
        if ($currentStatus !== $newStatus) {
            $data['version'] = $this->getRecord()->version + 1;
        } else {
            $data['version'] = $this->getRecord()->version;
        }
        // dd($data);
        return $data;
    }

    protected function getFormActions(): array
    {
        return [
            $this->getSaveFormAction()
                ->label(__('ms_lang.save_changes'))
                ->color('primary')
                ->action(function () {
                    $this->data['status'] = $this->getRecord()->status;
                    $this->save();
                }),

            Actions\Action::make('save_and_publish')
                ->label(__('ms_lang.save_and_publish'))
                ->color('success')
                ->icon('heroicon-o-check-circle')
                ->visible(fn() => $this->getRecord()->status === 'draft')
                ->action(function () {
                    $this->getRecord()->update(['status' => 'published']);
                    // dd($this->data['status']);
                    // $this->data['status'] = 'published';
                    // $this->save();
                    // dd($this->data);
                }),

            Actions\Action::make('save_as_draft')
                ->label(__('ms_lang.save_as_draft'))
                ->color('warning')
                ->icon('heroicon-o-document')
                ->visible(fn() => $this->getRecord()->status === 'published')
                ->action(function () {
                    // $this->data['status'] = 'draft';
                    // $this->save();
                    $this->getRecord()->update(['status' => 'draft']);
                }),

            $this->getCancelFormAction()
                ->label(__('ms_lang.cancel')),
        ];
    }

    protected function getSaveFormAction(): Actions\Action
    {
        return parent::getSaveFormAction()
            ->label(__('ms_lang.save_changes'))
            ->action(function () {
                $this->data['status'] = $this->getRecord()->status;
                $this->save();
            });
    }

    protected function getCancelFormAction(): Actions\Action
    {
        return parent::getCancelFormAction()
            ->label(__('ms_lang.cancel'));
    }

    public function getFormSchema(): array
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
                            'selectedQuizzes' => $this->selectedQuizzes,
                            'quizzes' => Quiz::where('teacher_id', Auth::id())
                                ->where('subject_id', $get('subject_id'))
                                ->when($this->quizSearch, fn($q) => $q->where('title', 'like', "%$this->quizSearch%"))
                                ->doesntHave('assigned_students')
                                ->doesntHave('assigned_classes')
                                ->get(),
                        ]),

                ])
                ->columns(1)
        ];
    }
}
