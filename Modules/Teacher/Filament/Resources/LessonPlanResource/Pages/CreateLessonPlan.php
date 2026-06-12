<?php

namespace Modules\Teacher\Filament\Resources\LessonPlanResource\Pages;

use Modules\Teacher\Filament\Resources\LessonPlanResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateLessonPlan extends CreateRecord
{
    protected static string $resource = LessonPlanResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->getRecord()]);
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title(__('ms_lang.lesson_plan_created'))
            ->body(__('ms_lang.lesson_plan_created_body'));
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['teacher_id'] = auth()->id();
        $data['version'] = 1;

        if (!isset($data['status'])) {
            $data['status'] = 'draft';
        }

        return $data;
    }

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()
                ->label(__('ms_lang.save_as_draft'))
                ->color('warning'),

            $this->getCreateAnotherFormAction()
                ->label(__('ms_lang.save_and_create_another')),

            Actions\Action::make('save_and_publish')
                ->label(__('ms_lang.save_and_publish'))
                ->color('success')
                ->icon('heroicon-o-check-circle')
                ->action(function () {
                    $this->data['status'] = 'published';
                    $this->create();
                }),

            $this->getCancelFormAction()
                ->label(__('ms_lang.cancel')),
        ];
    }

    protected function getCreateFormAction(): Actions\Action
    {
        return parent::getCreateFormAction()
            ->label(__('ms_lang.save_as_draft'))
            ->action(function () {
                $this->getRecord()->update(['status' => 'draft']);
            });
    }

    protected function getCreateAnotherFormAction(): Actions\Action
    {
        return parent::getCreateAnotherFormAction()
            ->label(__('ms_lang.save_and_create_another'))
            ->action(function () {
                $this->data['status'] = 'draft';
                $this->createAnother();
            });
    }

    // protected function getCancelFormAction(): Actions\Action
    // {
    //     return parent::getCancelFormAction()
    //         ->label(__('ms_lang.cancel'));
    // }
}
