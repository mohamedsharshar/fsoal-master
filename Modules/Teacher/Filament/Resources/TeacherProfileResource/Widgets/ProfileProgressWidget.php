<?php

namespace Modules\Teacher\Filament\Resources\TeacherProfileResource\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class ProfileProgressWidget extends Widget
{
    protected static string $view = 'modules.teacher.filament.resources.teacher-profile-resource.widgets.profile-progress-widget';

    protected int|string|array $columnSpan = 'full';
    
    public function getData(): array
    {
        $user = Auth::user();

        $steps = [
            'Personal info' => 1,
            'Subjects'      => 1,
            'Price'         => 1,
            'Experience'    => 0,
            'Skills'        => 0,
        ];

        $completed = collect($steps)->filter()->count();
        $total = count($steps);

        return [
            'steps' => $steps,
            'completed' => $completed,
            'total' => $total,
            'percent' => intval(($completed / $total) * 100),
        ];
    }

    public static function canView(): bool
    {
        return true;
    }
}
