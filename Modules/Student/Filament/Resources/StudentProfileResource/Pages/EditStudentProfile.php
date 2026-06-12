<?php

namespace Modules\Student\Filament\Resources\StudentProfileResource\Pages;

use App\Models\UserDetail;
use Modules\Student\Filament\Resources\StudentProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Modules\Student\Filament\Resources\StudentProfileResource\Widgets\ProfileProgressWidget;

class EditStudentProfile extends EditRecord
{
    protected static string $resource = StudentProfileResource::class;

    protected static ?string $cluster = 'Settings';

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

    // protected function getHeaderWidgets(): array
    // {
    //     return [
    //         ProfileProgressWidget::class,
    //     ];
    // }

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
