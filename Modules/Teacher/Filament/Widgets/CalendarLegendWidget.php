<?php

namespace Modules\Teacher\Filament\Widgets;

use App\Models\TeacherAvailability;
use Carbon\Carbon;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class CalendarLegendWidget extends Widget
{
    protected static string $view = 'modules.teacher.filament.widgets.calendar-legend-widget';



    
    protected int | string | array $columnSpan = 'full';
}
