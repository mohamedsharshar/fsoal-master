<?php

namespace Modules\Site\Http\Repository;

use App\Models\Subject;
use Doctrine\DBAL\Query\Limit;
use Modules\Site\Http\Interface\SubjectInterface;
use Modules\User\Models\User;

class SubjectRepository implements SubjectInterface
{
    public function all()
    {
        return Subject::all();
    }
    //-----------------------------------------------------
    public function find($id)
    {
        return Subject::find($id);
    }
    //-----------------------------------------------------
    public function create(array $data)
    {
        return Subject::create($data);
    }
    //-----------------------------------------------------
    public function update($id, array $data)
    {
        $subject = Subject::find($id);
        $subject->update($data);
        return $subject;
    }
    //-----------------------------------------------------
    public function delete($id)
    {
        $subject = Subject::find($id);
        $subject->delete();
        return $subject;
    }
    //-----------------------------------------------------
    public function getActiveSubjects($limit = 10)
    {
        $query = Subject::where('status', Subject::STATUS_ACTIVE);

        if (!is_null($limit)) {
            $query->limit($limit);
        }

        return $query->get();
    }
}
