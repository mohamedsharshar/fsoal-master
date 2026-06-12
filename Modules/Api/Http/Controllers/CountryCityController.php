<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\CountryCityResource;
use App\Models\CountryCity;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class CountryCityController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $query = CountryCity::query();

        $where = [
            'is_active' => 1
        ];

        if ($request->search && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->lang) {
            $query->where('lang', $request->lang);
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

        return $this->success(CountryCityResource::collection($results));
    }

    public function show(Request $request, $id)
    {

        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $result = CountryCity::query();

        $where['is_active'] = 1;

        $result = $result->where($where)->find($id);

        if (!$result) {
            return $this->error((object) [], _('ms_lang.no_results_found'));
        }

        return $this->success(new CountryCityResource($result));
    }
}
