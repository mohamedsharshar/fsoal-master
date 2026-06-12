<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\QuestionGroupResource;
use App\Models\Question;
use App\Models\QuestionGroup;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class QuestionGroupController extends Controller
{

    use ApiResponse;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $auth = Auth::guard('api')->user();

        $results = QuestionGroup::where('user_id', $auth->id)->get();

        if (!$results) {
            return $this->success((object) [], __('ms_lang.no_results_found'));
        }

        return $this->success(QuestionGroupResource::collection($results));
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

        $validator = Validator::make($request->all(),[
            'name'=> 'required|string|max:255',
            'description' => 'nullable|max:1000',
        ]);

        if($validator->fails()){
            return $this->error($validator->errors()->first());
        }

        $data = $validator->getData();

        $questionGroup = QuestionGroup::create([
            'name' => $data['name'],
            'description' => $data['description'],
            'user_id' => Auth::guard('api')->user()->id,
        ]);

        return $this->success(new QuestionGroupResource($questionGroup) , __('ms_lang.'));
    }

    public function storeQuestion(Request $request, $id)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');
        
        $validator = Validator::make($request->all(),[
            'groups' => 'required|json',
        ]);

        if($validator->fails()){
            return $this->error($validator->errors()->first());
        }

        $data = $validator->getData();

        $question = Question::find($id);

        $question->questionGroups()->sync(json_decode($data['groups']));

        return $this->success((object) [] , __('ms_lang.question_saved_to_group'));
    }

    public function deleteQuestion(Request $request, $id)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');
        
        $validator = Validator::make($request->all(),[
            'group_id' => 'required|exists:question_groups,id',
        ]);

        if($validator->fails()){
            return $this->error($validator->errors()->first());
        }

        $data = $validator->getData();

        $question = Question::find($id);

        $question->questionGroups()->detach($data['group_id']);

        return $this->success((object) [] , __('ms_lang.question_deleted_from_group'));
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
