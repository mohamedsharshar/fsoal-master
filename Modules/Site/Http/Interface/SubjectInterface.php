<?php

namespace Modules\Site\Http\Interface;

interface SubjectInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getActiveSubjects($limit = 10);
}