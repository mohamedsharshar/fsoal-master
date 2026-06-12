<?php

namespace Modules\Site\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;
use Modules\Site\Http\Services\PageService;
use Modules\Site\Http\Services\SubjectService;
use Modules\Site\Http\Services\TeacherService;

class SiteController extends Controller
{
    private  $subjectService;
    private  $teacherService;
    private  $pageService;
    private $root_view = 'site::pages.';
    public function __construct(SubjectService $subjectService, TeacherService $teacherService, PageService $pageService)
    {
        $this->subjectService = $subjectService;
        $this->teacherService = $teacherService;
        $this->pageService = $pageService;
    }

    public function index()
    {
        $subjects = $this->subjectService->getActiveSubjects(8);
        $teachers = $this->teacherService->getActiveTeachers();
        $how_it_works = $this->pageService->GetHowItWorks();
        $most_rated_teachers = $this->teacherService->getActiveTeachers(3);
        $services = $this->pageService->GetServices(3);
        $banners = $this->pageService->getActiveBanners(10);
        $testimonials = $this->pageService->getAllTestimonials();
        $stages = $this->pageService->getAllStages();
        $curriculums = $this->pageService->getAllCurriculums();
        // dd($stages, $curriculums);
        return view($this->root_view . 'home', compact('subjects', 'teachers', 'how_it_works', 'most_rated_teachers', 'services','banners','testimonials', 'curriculums', 'stages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('site::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('site::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('site::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}
}
