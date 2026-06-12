<?php

namespace Modules\Teacher\Filament\Resources\ClassPackageResource\Pages;

use App\Models\TeacherGroup;
use Modules\Teacher\Filament\Resources\ClassPackageResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Resources\Pages\Page;

class ClassPackageDetails extends Page
{
    protected static string $resource = ClassPackageResource::class;
    protected static string $view = 'teacher::filament.class-package.details';
    public $record;
    public $package;


    public function mount($record)
    {
        $this->record = $record;
        $this->package = TeacherGroup::with('lessonPlan')->find($this->record);
        if(!$this->package) {
            abort(404);
        }
        //dd($this->package);
    }

    public function getHeading(): string 
    {
        return $this->package->title;
    }

    public function getTitle(): string 
    {
        return $this->package->title;
    }

    public function getBreadcrumb(): ?string
    {
        return $this->package->title;
    }
   
}