<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\CurriculumResource;
use App\Models\Curriculum;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class CurriculumController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $query = Curriculum::query();

        $where = [
            'status' => 1
        ];

        if ($request->search && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        $results = $query->where($where);

        if ($request->sort_by && $request->sort_by == 'asc') {
            $query->orderBy('created_at', 'ASC');
        } else {
            $query->orderBy('created_at', 'DESC');
        }

        $results = $query->paginate(perPage: 10);

        if ($results->isEmpty()) {
            return $this->success((object) [], _('ms_lang.no_results_found'));
        }

        return $this->success(CurriculumResource::collection($results));
    }

    /**
     * Show the specified resource.
     */
    public function show(Request $request, $id)
    {

        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $result = Curriculum::query();

        $where['status'] = 1;

        $result = $result->where($where)->find($id);

        if (!$result) {
            return $this->error((object) [], _('ms_lang.no_results_found'));
        }

        return $this->success(new CurriculumResource($result));
    }

    public function current(Request $request)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $result = Curriculum::query();

        $where['status'] = 1;

        $auth = Auth::user();

        if (!$result) {
            return $this->error((object) [], _('ms_lang.no_results_found'));
        }

        return $this->success(new CurriculumResource($result));
    }
}
