<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\SubjectResource;
use App\Models\Subject;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class SubjectController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $query = Subject::query()->with('curriculum');

        $where = [
            'status' => 1
        ];

        if ($request->search && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        $results = $query->where($where);

        if($request->curriculum){
            $where['curriculum_id'] = $request->curriculum;
        }

        if ($request->sort_by && $request->sort_by == 'asc') {
            $query->orderBy('created_at', 'ASC');
        } else {
            $query->orderBy('created_at', 'DESC');
        }

        $results = $query->paginate(perPage: 10);

        if ($results->isEmpty()) {
            return $this->success((object) [], _('ms_lang.no_results_found'));
        }

        return $this->success(SubjectResource::collection($results));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('api::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    /**
     * Show the specified resource.
     */
    public function show( Request $request, $id)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $result = Subject::query();

        $where['status'] = 1;

        $result = $result->where($where)->find($id);

        if (!$result) {
            return $this->error((object) [], _('ms_lang.no_results_found'));
        }

        return $this->success(new SubjectResource($result));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('api::edit');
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
