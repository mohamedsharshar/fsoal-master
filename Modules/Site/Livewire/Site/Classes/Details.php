<?php

namespace Modules\Site\Livewire\Site\Classes;

use App\Models\TeacherGroup;
use Livewire\Component;

class Details extends Component
{


    public $class_id;  // lesson_id


    public function mount($id)
    {
        $this->class_id = $id;

        // $d = TeacherGroup::with(['teacher','subject'])->orderBy('title')->get();
        // dd($d[0]);

    }


    public function render()
    {
        $class = TeacherGroup::with(['teacher', 'teacher.userRates', 'curriculum', 'gradeLevel'])
            ->whereIn('type', ['class', 'package'])
            ->where('status', 'published')
            ->where('id', $this->class_id)
            ->firstOrFail();
        //dd($class->gradeLevel->name);
        // return;
        return view('site::livewire.site.classes.details', [
            'class' => $class,
            'classes' => TeacherGroup::with(['teacher', 'subject', 'gradeLevel', 'curriculum'])
                ->whereIn('type', ['class', 'package'])
                ->where('status', 'published')
                ->where('id', '!=', $class->id)
                ->where(function ($query) use ($class) {
                    $query->where('subject_id', $class->subject_id)
                        ->orWhere('grade_level_id', $class->grade_level_id)
                        ->orWhere('curriculum_id', $class->curriculum_id);
                })
                ->orderBy('title')
                ->get(),
        ])
            ->layout('site::livewire.site.layouts.app')
            ->title($class->title);
    }
}
