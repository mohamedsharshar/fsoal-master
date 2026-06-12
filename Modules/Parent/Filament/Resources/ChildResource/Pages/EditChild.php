<?php

namespace Modules\Parent\Filament\Resources\ChildResource\Pages;

use App\Models\CountryCity;
use App\Models\Stage;
use App\Models\UserCurriculumSubject;
use App\Models\UserDetail;
use Modules\Parent\Filament\Resources\ChildResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditChild extends EditRecord
{
    protected static string $resource = ChildResource::class;

    protected $details = [];
    protected $curriculumId = null;
    protected $subjectId = null;
    protected $userLang = 'ar';
    protected $countryId = null;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    public function getSubNavigation(): array
    {
        if (filled($cluster = static::getCluster())) {
            return $this->generateNavigationItems($cluster::getClusteredComponents());
        }

        return [];
    }

    public function mount($record): void
    {
        $this->record = $this->resolveRecord($record);
        if($this->record->parent_id !== Auth::id() && Auth::user()->role_id > 2){
            abort(403);
        }

        $details = UserDetail::where('user_id', $this->record->id)->first();
        $fillForm = [];
        if ($details) {
            $fillForm['details']['student_id'] = $details->student_id;
            $fillForm['details']['prefered_name'] = $details->prefered_name;
        }

        // Get curriculum and subject from user_curriculum_subjects
        $userCurriculumSubject = UserCurriculumSubject::where('user_id', $this->record->id)->first();
        if ($userCurriculumSubject) {
            $fillForm['curriculum_id'] = $userCurriculumSubject->curriculum_id;
            $fillForm['subject_id'] = $userCurriculumSubject->subject_id;
        }

        $this->form->fill(array_merge($fillForm, $this->record->toArray()));

    }

    public function mutateFormDataBeforeSave(array $data): array
    {
        $data['parent_id'] = Auth::id();

        // Store curriculum and subject for saving after record update
        $this->curriculumId = $data['curriculum_id'] ?? null;
        $this->subjectId = $data['subject_id'] ?? null;
        $this->userLang = $data['user_lang'] ?? $this->record->user_lang ?? 'ar';
        $this->countryId = $data['country_id'] ?? $this->record->country_id ?? null;

        // Remove curriculum_id and subject_id from user data as they're not user fields
        unset($data['curriculum_id'], $data['subject_id']);

        $this->details = $data['details'];
        if(!isset($data['password']) || $data['password'] == null){
            unset($data['password']);
        }

        unset($data['details']);
        // dd($data);
        return $data;

    }

    public function afterSave()
    {
        UserDetail::updateOrCreate([
            'user_id' => $this->record->id
        ], $this->details);

        // Update or create curriculum and subject
        if ($this->curriculumId && $this->subjectId) {
            // Get lang_id from country_id or find by language code
            $langId = null;
            if ($this->countryId) {
                $country = CountryCity::find($this->countryId);
                if ($country) {
                    // Try to find a country with matching lang code
                    $langCountry = CountryCity::where('lang', $this->userLang)
                        ->where('parent_id', 0)
                        ->first();
                    $langId = $langCountry?->id ?? $country->id;
                }
            }
            
            // If lang_id still not found, try to find any country with matching lang
            if (!$langId) {
                $langCountry = CountryCity::where('lang', $this->userLang)
                    ->where('parent_id', 0)
                    ->first();
                $langId = $langCountry?->id ?? 1; // Default to 1 if not found
            }

            // Get default stage_id (first active stage)
            $stageId = Stage::where('status', Stage::STATUS_ACTIVE)
                ->orderBy('id')
                ->first()?->id ?? 1;

            // Update or create user curriculum subject
            UserCurriculumSubject::updateOrCreate(
                [
                    'user_id' => $this->record->id,
                ],
                [
                    'curriculum_id' => $this->curriculumId,
                    'subject_id' => $this->subjectId,
                    'lang_id' => $langId,
                    'stage_id' => $stageId,
                ]
            );
        }
    }
}
