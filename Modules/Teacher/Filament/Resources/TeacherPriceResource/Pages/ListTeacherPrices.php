<?php

namespace Modules\Teacher\Filament\Resources\TeacherPriceResource\Pages;

use App\Models\TeacherSubjectPrice;
use App\Models\UserCurriculumSubject;
use Livewire\Attributes\On;
use Modules\Teacher\Filament\Resources\TeacherPriceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ListTeacherPrices extends ListRecords
{
    protected static string $resource = TeacherPriceResource::class;
    protected static string $view = 'filament.components.pricing-table';

    public array $pendingPrices = [];

    public function mount(): void
    {
        parent::mount();

        $teacherId = Auth::id();
        if (!$teacherId) {
            return;
        }

        // Ensure a price row exists for each subject assigned to this teacher
        $subjectIds = UserCurriculumSubject::where('user_id', $teacherId)
            ->pluck('subject_id')
            ->filter()
            ->unique()
            ->all();

        foreach ($subjectIds as $subjectId) {
            TeacherSubjectPrice::firstOrCreate(
                [
                    'teacher_id' => $teacherId,
                    'subject_id' => $subjectId,
                ],
                [
                    'hourly_rate' => 0, // default value
                ]
            );
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            //Actions\CreateAction::make(),
        ];
    }

    public function triggerSaveConfirmation(): void
    {
        $this->dispatch('confirm-save-changes');
    }

    public function saveChanges(): void
    {
        try {
            foreach ($this->pendingPrices as $id => $hourlyRate) {
                // dd($hourlyRate);
                $validator = Validator::make(
                    ['hourly_rate' => $hourlyRate],
                    ['hourly_rate' => ['required', 'integer', 'min:1']]
                );

                if ($validator->fails()) {
                    $this->dispatch('validation-error',
                        message: __('ms_lang.invalid_price_format')
                    );
                    return;
                }
            }

            foreach ($this->pendingPrices as $id => $hourlyRate) {
                $price = TeacherSubjectPrice::find($id);

                if ($price && $price->teacher_id === Auth::id()) {
                    $price->update(['hourly_rate' => $hourlyRate]);
                }
            }

            $this->pendingPrices = [];

            $this->refreshTable();

            $this->dispatch('record-saved-successfully');

        } catch (\Exception $e) {
            Notification::make()
                ->danger()
                ->title(__('ms_lang.error'))
                ->body(__('ms_lang.failed_to_save_changes'))
                ->send();
        }
    }

    public function updatePendingPrice($recordId, $newValue): void
    {
        $this->pendingPrices[$recordId] = $newValue;
    }

    private function refreshTable(): void
    {
        $this->resetPage();
    }

    #[On('saveChanges')]
    public function handleSaveChanges(): void
    {
        $this->saveChanges();
    }

    #[On('discardChanges')]
    public function handleDiscardChanges(): void
    {
        $this->reset(['pendingPrices']);
        $this->refreshTable();
        $this->dispatch('record-reset-successfully');
    }

    public function getTitle(): string
    {
        return __('ms_lang.pricing_management');
    }

    public function getHeading(): string
    {
        return __('ms_lang.pricing_management');
    }

    public function getSubheading(): ?string
    {
        return __('ms_lang.manage_your_hourly_rates_per_subject');
    }
}
