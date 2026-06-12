<?php

namespace Modules\Site\Http\Repository;

use App\Models\ArtMins;
use App\Models\Banner;
use App\Models\Curriculum;
use App\Models\Stage;
use App\Models\Testimonial;
use Doctrine\DBAL\Query\Limit;
use Modules\Site\Http\Interface\PageInterface;


class PageRepository implements PageInterface
{
    public function all()
    {
        return ArtMins::all();
    }
    //-----------------------------------------------------
    public function find($id)
    {
        return ArtMins::find($id);
    }
    //-----------------------------------------------------
    public function create(array $data)
    {
        return ArtMins::create($data);
    }
    //-----------------------------------------------------
    public function update($id, array $data)
    {
        $subject = ArtMins::find($id);
        $subject->update($data);
        return $subject;
    }
    //-----------------------------------------------------
    public function delete($id)
    {
        $subject = ArtMins::find($id);
        $subject->delete();
        return $subject;
    }
    //-----------------------------------------------------
    public function getActivePages($limit = 10)
    {

        $query = ArtMins::where('status', 1);

        if (!is_null($limit)) {
            $query->limit($limit);
        }

        return $query->get();
    }
    //--------------------------------------------------------
    public function GetHowItWorks($limit = 3)
    {
        $query = ArtMins::where('status', 1)->where('type', ArtMins::HOWITWORKS);

        if (!is_null($limit)) {
            $query->limit($limit);
        }

        return $query->get();
    }

    //---------------------------------------------------------
    public function GETSERVICES($limit = 3)
    {
        $query = ArtMins::where('status', 1)->where('type', ArtMins::SERVICES);

        if (!is_null($limit)) {
            $query->limit($limit);
        }

        return $query->get();
    }
    //---------------------------------------------------------
    public function getActiveBanners($limit = 3) {
         $query = Banner::where('status', 1);

        if (!is_null($limit)) {
            $query->limit($limit);
        }

        return $query->get();
    }
    //-----------------------------------------------------------
    public function getAllTestimonials() {
        return Testimonial::all();
    }
    //-----------------------------------------------------------
    public function getAllStages() {
        return Stage::all();
    }
    //-----------------------------------------------------------
    public function getAllCurriculums() {
        return Curriculum::all();
    }
}
