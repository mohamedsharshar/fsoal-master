<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\TeacherGroupCollection;
use App\Http\Resources\TeacherGroupResource;
use App\Models\LoginToken;
use App\Models\TeacherGroup;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ClassController extends Controller
{

    use ApiResponse;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $type)
    {

        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $query = TeacherGroup::query()
            ->when($type == 'package', fn($q) => $q->where('start_date', '>', now()))
            ->when($type == 'class', fn($q) => $q->where('class_start_time', '>', now()));

        $where = [
            'status' => 'published',
            'type' => $type,
        ];

        $with = [
            'subject',
            'lessonPlan',
            'teacher',
            'teacher.userRates',
            'enrollments',
            // 'teacher.user_average_rating',
            // 'units',
            // 'units.lesson_plans',
            'curriculum',
        ];

        if ($request->search && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->date) {
            $query->whereDate('class_start_time', $request->date);
        }

        if ($request->subject) {
            $subjects = explode(',', $request->subject);

            $query->whereIn('subject_id', $subjects);
        }

        if ($request->price) {
            $price = explode(',', $request->price);

            $minPrice = $price[0];
            $maxPrice = $price[1];

            $query->whereBetween('price_per_student', [$minPrice, $maxPrice]);
        }

        if ($request->langs) {
            $langs = explode(',', $request->langs);

            $query->whereIn('language', $langs);
            // $query->whereHas(
            //     'langs',
            //     fn($q) => $q
            //         ->whereIn('language', $langs)
            // );
        }


        $results = $query->with($with)->where($where);

        if ($request->sort_by && $request->sort_by == 'asc') {
            $query->orderBy('created_at', 'ASC');
        } else {
            $query->orderBy('created_at', 'DESC');
        }

        $results = $query->paginate(perPage: 10);

        if ($results->isEmpty()) {
            return $this->success((object) [], __('ms_lang.no_results_found'));
        }

        return $this->success(new TeacherGroupCollection($results));
        // return $this->success($results);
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
    public function show(Request $request, $type, $id)
    {
        try {
            $lang = $request->header('lang');

            App::setLocale($lang ?: 'ar');

            $query = TeacherGroup::query();

            $where = [
                'status' => 'published',
                'type' => $type,
            ];

            $with = [
                'subject',
                'lessonPlan',
                'teacher',
                'teacher.userRates',
                // 'teacher.user_average_rating',
                'units' => fn($q) => $q->orderBy('order'),
                'units.lesson_plans',
                'curriculum',
            ];

            $result = $query->with($with)->where($where)->find($id);

            // dd($result);

            if (!$result) {
                return $this->error((object) [], __('ms_lang.no_results_found'));
            }

            return $this->success(new TeacherGroupResource($result));
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function join(Request $request, $type, $id)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $class = TeacherGroup::with('enrollments')->where('type', $type)->where('id', $id)->first();

        if (!$class) {
            return $this->success((object) [], __('ms_lang.no_results_found'));
        }

        if (!$class->enrollments()->where('student_id', Auth::id())->exists()) {
            return $this->success((object) [], __('ms_lang.youre_not_enrolled_at_this_class'));
        }

        $token = Str::random(60);
        $loginToken = LoginToken::create([
            'user_id' => Auth::id(),
            'expires_at' => now()->addMinutes($class->duration_minutes),
            'token' => hash('sha256', $token),
        ]);

        $link = "{$class->student_link}/{$class->teacher_id}/{$token}";

        return $this->success([
            'link' => $link,
        ]);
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
