<?php

namespace Modules\Site\Livewire\Site\Teacher;

use App\Models\TeacherGroup;
use Livewire\Component;

class Classes extends Component
{
    public $teacher_id;

    public function mount($teacher_id = 0)
    {
        $this->teacher_id = $teacher_id;
    }
    public function render()
    {
        return view('site::livewire.site.teacher.classes', [
            'classes' => TeacherGroup::with(['teacher', 'teacher.userRates', 'curriculum'])
                ->where('type', 'package')
                ->get(),

        ]);
    }
}
