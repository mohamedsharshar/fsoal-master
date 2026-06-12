<?php
namespace Modules\Site\Http\Services;

use Modules\Site\Http\Interface\PageInterface;
use Modules\Site\Http\Interface\SubjectInterface;

class PageService
{
    protected $pageRepository;

    public function __construct(PageInterface $pageRepository)
    {
        $this->pageRepository = $pageRepository;
    }

    public function GetHowItWorks($limit = 3)
    {
        return $this->pageRepository->GetHowItWorks($limit);
    }

    //----------------------------------------------
    public function GetServices($limit = 3)
    {
        return $this->pageRepository->GETSERVICES($limit);
    }
    //-----------------------------------------------
    public function getActiveBanners($limit = 10)
    {
        return $this->pageRepository->getActiveBanners($limit);
    }
    //-------------------------------------------------
    public function getAllTestimonials($limit = 10)
    {
        return $this->pageRepository->getAllTestimonials($limit);
    }
    //-------------------------------------------------
    public function getAllStages()
    {
        return $this->pageRepository->getAllStages();
    }
    //-------------------------------------------------
    public function getAllCurriculums()
    {
        return $this->pageRepository->getAllCurriculums();
    }
}
