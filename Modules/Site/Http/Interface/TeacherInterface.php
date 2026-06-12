<?php

namespace Modules\Site\Http\Interface;

interface TeacherInterface
{
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function getActiveTeacher($limit = 10, $with = []);
    public function getActiveFilterTeacher($limit = 10);
}