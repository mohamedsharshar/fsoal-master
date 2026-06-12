<?php

namespace Modules\Site\Http\Repository;

use App\Models\Subject;
use App\Models\User ;
use Doctrine\DBAL\Query\Limit;
use Modules\Site\Http\Interface\SubjectInterface;
use Modules\Site\Http\Interface\TeacherInterface;


class TeacherRepository implements TeacherInterface
{
public function all()
    {
        return User::where('role_id', User::TEACHER)
          ->get();
    }
    //-----------------------------------------------------
    public function find($id)
    {
        return User::find($id);
    }
    //-----------------------------------------------------
    public function create(array $data)
    {
        return User::create($data);
    }
    //-----------------------------------------------------
    public function update($id, array $data)
    {
        $subject = User::find($id);
        $subject->update($data);
        return $subject;
    }
    //-----------------------------------------------------
    public function delete($id)
    {
        $subject = User::find($id);
        $subject->delete();
        return $subject;
    }
    //-----------------------------------------------------
    public function getActiveTeacher($limit = 10, $with = [])
    {
        $query = User::query()->where('role_id', User::TEACHER)->where('status','active');

        if(count($with)) {
            $query->with($with);
        }
        
        if (!is_null($limit)) {
            $query->limit($limit);
        }


        return $query->get();
    }

    public function getActiveFilterTeacher($limit = 10)
    {
        $query = User::where('role_id', User::TEACHER)->where('is_active','Y');

        if (!is_null($limit)) {
            $query->limit($limit);
        }

        return $query->get();
    }

}
