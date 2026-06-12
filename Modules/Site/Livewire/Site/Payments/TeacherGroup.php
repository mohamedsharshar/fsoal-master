<?php

namespace Modules\Site\Livewire\Site\Payments;

use App\Models\TeacherGroup as ModelsTeacherGroup;
use Livewire\Component;

class TeacherGroup extends Component
{

    public $id;

    public function render()
    {
        return view('site::livewire.site.payments.teacher-group', [
            'class' => ModelsTeacherGroup::with(['teacher', 'teacher.userRates', 'teacher.lessons'])->findOrFail($this->id),
        ]);
    }
}
