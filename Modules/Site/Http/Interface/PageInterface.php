<?php

namespace Modules\Site\Http\Interface;

interface PageInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getActivePages($limit = 10);
    public function GetHowItWorks($limit = 3);
    public function GETSERVICES($limit = 3);
    public function getActiveBanners($limit = 3);
     public function getAllTestimonials();
     public function getAllStages();
     public function getAllCurriculums();
}
