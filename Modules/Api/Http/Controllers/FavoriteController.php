<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\TeacherGroupCollection;
use App\Http\Resources\UserCollection;
use App\Models\TeacherGroup;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class FavoriteController extends Controller
{

    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $type)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $auth = Auth::guard('api')->user();

        $query = $type == 'teachers'
            ? $auth->favoriteTeachers()
            : $auth->favoriteClasses();

        if ($request->search && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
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

        return $type == 'teacher'
            ? $this->success(new UserCollection($results))
            : $this->success(new TeacherGroupCollection($results));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $type)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $validator = $type == 'teacher'
            ? Validator::make($request->all(), [
                'teacher_id' => 'required|exists:users,id',
            ])
            : Validator::make($request->all(), rules: [
                'class_id' => 'required|exists:teacher_groups,id',
            ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 200);
        }

        $data = $validator->getData();

        $auth = Auth::guard('api')->user();

        if ($auth->role_id != User::STUDENT) {
            return $this->error((object) [], _('ms_lang.only_students_can_add_to_favorites'));
        }

        if ($type == 'teacher') {

            if (User::find($data['teacher_id'])->role_id != User::TEACHER) {
                return $this->error((object) [], _('ms_lang.you_can_only_favorite_teachers'));
            };

            $auth->favoriteTeachers()->toggle($data['teacher_id']);

            return $auth->favoriteTeachers->contains($data['teacher_id'])
                ? $this->success((object) [], _('ms_lang.teacher_favorited'))
                : $this->success((object) [], _('ms_lang.teacher_unfavorited'));
        } else {

            if (TeacherGroup::find($data['class_id'])->type == 'private') {
                return $this->error((object) [], _('ms_lang.only_classes_courses_can_be_favorited'));
            }

            $auth->favoriteClasses()->toggle($data['class_id']);

            return $auth->favoriteClasses->contains($data['class_id'])
                ? $this->success((object) [], _('ms_lang.class_favorited'))
                : $this->success((object) [], _('ms_lang.class_unfavorited'));
        }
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
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}
}
