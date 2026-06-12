<?php

namespace Modules\Site\Http\Repository;

use App\Models\Stage;
use Modules\Site\Http\Interface\StageInterface;
use Modules\User\Models\User;

class StageRepository implements StageInterface
{
    //-----------------------------------------------------
    public function all()
    {
        return Stage::all();
    }

    //-----------------------------------------------------
    public function find($id)
    {
        return Stage::find($id);
    }

    //-----------------------------------------------------
    public function create(array $data)
    {
        return Stage::create($data);
    }

    //-----------------------------------------------------
    public function update($id, array $data)
    {
        $stage = Stage::find($id);
        if ($stage) {
            $stage->update($data);
        }
        return $stage;
    }

    //-----------------------------------------------------
    public function delete($id)
    {
        $stage = Stage::find($id);
        if ($stage) {
            $stage->delete();
        }
        return $stage;
    }

    //-----------------------------------------------------
    public function getActiveStages($limit = null)
    {
        $query = Stage::where('status', true);

        if (!is_null($limit)) {
            $query->limit($limit);
        }

        return $query->get();
    }

    //-----------------------------------------------------
    public function getActiveSubjects()
    {
        // Example implementation – update as needed
        return \App\Models\Subject::where('status', 'active')->get();
    }
}
