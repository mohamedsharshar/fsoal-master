<?php

namespace Modules\Site\Livewire\Site\Home;

use App\Models\Enrollment;
use App\Models\TeacherGroup;
use Livewire\Component;

use Modules\Site\Http\Services\PageService;
use Modules\Site\Http\Services\SubjectService;
use Modules\Site\Http\Services\TeacherService;

class Subjects extends Component
{

    public $subjects;
    public $teachers;
    public $how_it_works;
    public $most_rated_teachers;
    public $services;
    public $banners;
    public $testimonials;
    public $stages;
    public $curriculums;


     public function mount(
      SubjectService $subjectService, TeacherService $teacherService,PageService $pageService
    ) {
        $this->subjects = $subjectService->getActiveSubjects(8);
        $this->teachers = $teacherService->getActiveTeachers();
        $this->how_it_works = $pageService->GetHowItWorks();
        $this->most_rated_teachers = $teacherService->getActiveTeachers(3);
        $this->services = $pageService->GetServices(3);
        $this->banners = $pageService->getActiveBanners(10);
        $this->testimonials = $pageService->getAllTestimonials();
        $this->stages = $pageService->getAllStages();
        $this->curriculums = $pageService->getAllCurriculums();
    }
    public function render()
    {
        return view('site::livewire.site.home.subjects');
    }



   public function getEnrollStudents($subject_id){

    $groupIds = TeacherGroup::where('subject_id', $subject_id)->pluck('id');

    $uniqueStudentCount = Enrollment::whereIn('group_id', $groupIds)
        ->distinct('student_id')
        ->count('student_id');


        if(app()->getLocale() == 'ar'){
            $Data = 'اكثر من '.$uniqueStudentCount.' طالب';
        }else{
            $Data = 'More than '.$uniqueStudentCount.' students';
         }


    return    $Data;
   }










}
