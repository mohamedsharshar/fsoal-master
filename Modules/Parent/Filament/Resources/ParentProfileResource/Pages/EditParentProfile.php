<?php

namespace Modules\Parent\Filament\Resources\ParentProfileResource\Pages;

use App\Models\UserDetail;
use Modules\Parent\Filament\Resources\ParentProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Modules\Parent\Filament\Resources\ParentProfileResource\Widgets\ProfileProgressWidget;

class EditParentProfile extends EditRecord
{
    protected static string $resource = ParentProfileResource::class;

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
           // Actions\ViewAction::make(),
        ];
    }

    // public function mutateFormDataBeforeSave(array $data): array
    // {

    //     $data['bio']['ar'] = strip_tags($data['bio']['ar']);
    //     $data['bio']['en'] = strip_tags($data['bio']['en']);

    //     return $data;
    // }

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
