<?php

use App\Models\SettingMs;
use App\Models\UserCurriculumSubject;
use Illuminate\Support\Facades\App;

function GetDefaultProfileImage()
{
    return asset('modules/site/images/cs6.png');
}

function getSettings(): SettingMs
{
    return SettingMs::firstOrCreate(
        ['id' => 1],
        [
            'type' => 1,
            'name' => 'الإعدادات الافتراضية',
            'name_en' => 'Default Settings',
            'min_independent_login' => 8,
            'max_children_for_parent' => 5,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]
    );
}

function getAge($date): int
{
    return \Carbon\Carbon::parse($date)->age;
}

function parseDate($date)
{
    return $date ? \Carbon\Carbon::parse($date)->locale(App::getLocale()) : null;
}

function getMinutesInterval($minutes)
{
    return \Carbon\CarbonInterval::minutes($minutes)->cascade();
}




function getUserCurriculumData($userId)
{
    $subjects = collect();
    $langs = collect();
    $curriculums = collect();
    $stages = collect();

    if (!$userId) {
        return compact('subjects', 'langs', 'curriculums', 'stages');
    }

    $data = UserCurriculumSubject::with(['subject', 'lang', 'curriculum', 'stage'])
        ->where('user_id', $userId)
        ->get();

    if (count($data) > 0) {
        $subjects = $data->pluck('subject')->filter()->unique('id')->values();
        $langs = $data->pluck('lang')->filter()->unique('id')->values();
        $curriculums = $data->pluck('curriculum')->filter()->unique('id')->values();
        $stages = $data->pluck('stage')->filter()->unique('id')->values();
    }

    return compact('subjects', 'langs', 'curriculums', 'stages');
}
