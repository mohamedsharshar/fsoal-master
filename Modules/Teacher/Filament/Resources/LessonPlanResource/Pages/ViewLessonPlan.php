<?php

namespace Modules\Teacher\Filament\Resources\LessonPlanResource\Pages;

use App\Models\LessonPlan;
use Filament\Actions;
use Filament\Forms\Components\Placeholder;
use Filament\Resources\Pages\ViewRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\HtmlString;
use Modules\Teacher\Filament\Resources\LessonPlanResource;

class ViewLessonPlan extends ViewRecord
{
    protected static string $resource = LessonPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->label(__('ms_lang.edit')),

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

            //         return redirect(static::getResource()::getUrl('edit', ['record' => $newPlan]));
            //     }),

            Actions\Action::make('share_link')
                ->label(__('ms_lang.get_share_link'))
                ->icon('heroicon-o-share')
                ->color('info')
                ->visible(fn () => $this->getRecord()->is_shared)
                ->action(function () {
                    $url = route('lesson-plans.student-view', $this->getRecord());

                    Notification::make()
                        ->title(__('ms_lang.share_link_copied'))
                        ->body(__('ms_lang.share_link_body', ['url' => $url]))
                        ->success()
                        ->persistent()
                        ->send();
                }),

            Actions\DeleteAction::make()
                ->visible(fn (LessonPlan $record): bool =>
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
}
