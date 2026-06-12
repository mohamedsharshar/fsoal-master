<?php

namespace Modules\Parent\Filament\Resources\ChildResource\Pages;

use App\Models\CountryCity;
use App\Models\Stage;
use App\Models\User;
use App\Models\UserCurriculumSubject;
use App\Models\UserDetail;
use Modules\Parent\Filament\Resources\ChildResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CreateChild extends CreateRecord
{
    protected static string $resource = ChildResource::class;
    protected $details = [];
    protected $curriculumId = null;
    protected $subjectId = null;
    protected $userLang = 'ar';
    protected $countryId = null;

    public function getSubNavigation(): array
    {
        if (filled($cluster = static::getCluster())) {
            return $this->generateNavigationItems($cluster::getClusteredComponents());
        }

        return [];
    }

    public function mutateFormDataBeforeCreate(array $data): array
    {
        $data['parent_id'] = Auth::id();
        
        // Always generate a unique email - ensure it's never empty
        $email = isset($data['email']) ? trim((string) $data['email']) : '';
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Generate a unique email
            do {
                $data['email'] = 'child_' . Auth::id() . '_' . time() . '_' . uniqid() . '@system.local';
            } while (User::where('email', $data['email'])->exists());
        } else {
            $data['email'] = $email;
        }
        
        // Final safety check - ensure email is never empty
        if (empty($data['email'])) {
            do {
                $data['email'] = 'child_' . Auth::id() . '_' . time() . '_' . uniqid() . '@system.local';
            } while (User::where('email', $data['email'])->exists());
        }

        if (empty($data['password'])) {
            $data['password'] = Hash::make('12345678');
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        if (empty($data['user_lang'])) {
            $data['user_lang'] = 'ar';
        }

        // Store data for saving after record creation
        $this->curriculumId = $data['curriculum_id'] ?? null;
        $this->subjectId = $data['subject_id'] ?? null;
        $this->userLang = $data['user_lang'] ?? 'ar';
        $this->countryId = $data['country_id'] ?? null;

        // Remove curriculum_id and subject_id from user data as they're not user fields
        unset($data['curriculum_id'], $data['subject_id']);

        $this->details = $data['details'];

        unset($data['details']);

        return $data;
    }

    public function mount(): void
    {
         $this->authorizeAccess();

        $this->fillForm();

        $this->previousUrl = url()->previous();

        $settings = getSettings();
        // dd($settings);
        if (!$settings) {
            abort(403, __('ms_lang.settings_not_found'));
        }

        if ($settings->max_children_for_parent < Auth::user()->children()->count()) {
            abort(403);
        }

    }

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        // Final check - ensure email is never empty before database insert
        if (empty($data['email']) || trim($data['email']) === '') {
            do {
                $data['email'] = 'child_' . Auth::id() . '_' . time() . '_' . uniqid() . '@system.local';
            } while (User::where('email', $data['email'])->exists());
        }
        
        return static::getModel()::create($data);
    }

    public function afterCreate()
    {
        UserDetail::updateOrCreate([
            'user_id' => $this->record->id
        ], $this->details);

        // Save curriculum and subject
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

            UserCurriculumSubject::create([
                'user_id' => $this->record->id,
                'curriculum_id' => $this->curriculumId,
                'subject_id' => $this->subjectId,
                'lang_id' => $langId,
                'stage_id' => $stageId,
            ]);
        }
    }
}
