<?php

namespace Modules\Teacher\Filament\Resources\TeacherProfileResource\Pages;

use App\Models\UserDetail;
use Modules\Teacher\Filament\Resources\TeacherProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;
use Modules\Teacher\Filament\Resources\TeacherProfileResource\Widgets\ProfileProgressWidget;

class EditTeacherProfile extends EditRecord
{
    protected static string $resource = TeacherProfileResource::class;

    protected static ?string $cluster = 'Settings';


    public function mount($record): void
    {
        $this->record = $this->resolveRecord($record);

        $this->authorizeAccess();

        $data = $this->getRecord()->attributesToArray();

        $details = UserDetail::firstOrCreate([
            'user_id' => Auth::id(),
        ]);

        $data['lesson_buffer_time'] = $details->lesson_buffer_time;
        // dd($data);
        $this->form->fill($data);

        $this->previousUrl = url()->previous();
    }

    public function getSubNavigation(): array
    {
        if (filled($cluster = static::getCluster())) {
            return $this->generateNavigationItems($cluster::getClusteredComponents());
        }

        return [];
    }
    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }

    public function mutateFormDataBeforeSave(array $data): array
    {

        $data['bio']['ar'] = strip_tags($data['bio']['ar']);
        $data['bio']['en'] = strip_tags($data['bio']['en']);

        $details = UserDetail::firstOrCreate([
            'user_id' => Auth::id(),
        ]);

        $details->lesson_buffer_time = $data['lesson_buffer_time'];
        $details->trial_lesson = $data['trial_lesson'] ?: 0;

        $details->save();
        unset($data['lesson_buffer_time'], $data['trial_lesson']);

        return $data;
    }

    protected function getHeaderWidgets(): array
    {
        return [
            ProfileProgressWidget::class,
        ];
    }

    // protected function getFormActions(): array
    // {
    //     return [
    //         // Actions\Action::make('saveNext')
    //         //     ->label('Save & Next')
    //         //     ->action(function () {
    //         //         // Save the form using the built-in save()
    //         //         $this->save();

    //         //         // Move to next tab
    //         //         $tabs = array_keys($this->getTabs());
    //         //         $currentIndex = array_search($this->activeTab, $tabs);

    //         //         // if ($currentIndex !== false && isset($tabs[$currentIndex + 1])) {
    //         //         //     $this->activeTab = $tabs[$currentIndex + 1];
    //         //         // }
    //         //     }),
    //     ];
    // }

    public function getTitle(): string
    {
        return __('ms_lang.personal_information');
    }

    public function getBreadcrumbs(): array
    {

        $breadcrumbs = [
            __('ms_lang.personal_information')
        ];

        return $breadcrumbs;
    }

    
}
