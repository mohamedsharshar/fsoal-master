<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserRateCollection;
use App\Http\Resources\UserRateResource;
use App\Models\User;
use App\Models\UserRate;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserRateController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $id)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $query = UserRate::query()->with(['author']);

        $where = [
            'tutor_id' => $id
        ];

        // if ($request->search && $request->search != '') {
        //     $query->where('name', 'like', '%' . $request->search . '%')
        //         ->orWhere('description', 'like', '%' . $request->search . '%');
        // }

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

        return $this->success(new UserRateCollection($results));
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
    public function store(Request $request)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $validator = Validator::make($request->all(), [
            'rate' => 'required|numeric',
            'comment' => 'required|string|max:1000',
            'teacher_id' => 'required|exists:users,id',
            'class_id' => 'required|exists:teacher_groups,id',
        ]);

        if($validator->fails()) {
            return $this->success((object) [], $validator->errors()->first());
        }

        $data = $validator->getData();

        UserRate::create([
            'rate' => $data['rate'],
            'comment' => $data['comment'],
            'tutor_id' => $data['teacher_id'],
            'user_id' => Auth::guard('api')->id(),
            'session_id' => $data['class_id'],
            'type' => 'review',
        ]);

        return $this->success((object) [], __('ms_lang.review_sent_successfully'));
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('api::show');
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
