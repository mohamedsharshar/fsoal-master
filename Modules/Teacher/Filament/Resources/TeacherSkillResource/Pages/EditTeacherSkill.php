<?php

namespace Modules\Teacher\Filament\Resources\TeacherSkillResource\Pages;

use App\Models\Skill;
use App\Models\TeacherSkill;
use Modules\Teacher\Filament\Resources\TeacherSkillResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditTeacherSkill extends EditRecord
{
    protected static string $resource = TeacherSkillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),

        ];
    }

    public function mount($record): void
    {
        if (Auth::id() != $record) {
            abort(403);
        }

        $this->record = $this->resolveRecord($record);

        $skills = Skill::pluck('id')->toArray();
        $userSkills = Auth::user()->skills()->pluck('skills.id')->toArray();

        $formSkills = [];
        foreach ($skills as $id) {
            $formSkills[$id] = in_array($id, $userSkills);
        }

        // ✅ صح كده
        $this->form->fill([
            'skills' => $formSkills,
        ]);
    }

    public function getSubNavigation(): array
    {
        if (filled($cluster = static::getCluster())) {
            return $this->generateNavigationItems($cluster::getClusteredComponents());
        }

        return [];
    }

    public function mutateFormDataBeforeSave(array $data): array
    {
        $selectedSkills = collect($data['skills'] ?? [])
            ->filter(fn($value) => $value) // بس اللي معمول له true
            ->keys() // هات الـ IDs
            ->toArray();

        // احفظ في جدول الربط
        $this->record->skills()->sync($selectedSkills);

        // متحفظش skills كـ string
        unset($data['skills']);

        return $data;
    }

    protected function afterSave(): void
    {
        $selectedSkills = collect($this->form->getState()['skills'] ?? [])
            ->filter(fn($value) => $value)
            ->keys();

        $this->record->skills()->sync($selectedSkills);

        $this->dispatch('record-saved-successfully');
        //   $this->notify('success', __('تم حفظ المهارات بنجاح'));
    }

    protected function getSaveFormAction(): \Filament\Actions\Action
    {
        return parent::getSaveFormAction()
            ->label(__('حفظ التغييرات'))

            ->icon('heroicon-o-check-circle')
            ->extraAttributes([
                'class' => 'px-6 py-2  w-full ',
            ]);
    }

    protected function getCancelFormAction(): \Filament\Actions\Action
    {
         return parent::getCancelFormAction()
        ->visible(false); 
    }
}
