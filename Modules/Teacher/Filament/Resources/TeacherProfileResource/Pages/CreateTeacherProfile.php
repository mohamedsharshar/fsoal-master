<?php

namespace Modules\Teacher\Filament\Resources\TeacherProfileResource\Pages;

use App\Models\UserDetail;
use Modules\Teacher\Filament\Resources\TeacherProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateTeacherProfile extends CreateRecord
{
    protected static string $resource = TeacherProfileResource::class;

    public function mutateFormDataBeforeCreate(array $data): array
    {

        $details = UserDetail::firstOrCreate([
            'user_id' => Auth::id(),
        ]);

        $details->lesson_buffer_time = $data['lesson_buffer_time'];
        unset($data['lesson_buffer_time']);

        return $data;
    }
}
