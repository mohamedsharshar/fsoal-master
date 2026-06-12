<?php

namespace Modules\Api\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationCollection;
use App\Models\Notification;
use App\Models\NotificationUsersStatuses;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $lang = $request->header('lang');

        App::setLocale($lang ?: 'ar');

        $user = Auth::guard('api')->user();

        $results = Notification::whereJsonContains('to_users', $user->id)->paginate(10);

        if($results->isEmpty())
        {
            return $this->success((object) [], __('ms_lang.you_dont_have_notifications'));
        }

        return $this->success(new NotificationCollection($results));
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
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {

        $user = Auth::guard('api')->user();
        $notification = Notification::find($id);

        $users = json_decode($notification->to_users);

        if(!in_array($user->id, $users)){
            return $this->error((object) [], 'Erorr');
        };

        $status = NotificationUsersStatuses::firstOrCreate([
            'notification_id' => $notification->id,
            'user_id' => $user->id,
        ], [
            'status' => Notification::STATUS_UNREAD,
        ]);

        if($status->status != Notification::STATUS_READ){
            $status->update([
                'status' => Notification::STATUS_READ,
                'read_at' => now(),
            ]);
        }

        return $this->success((object) [], __('ms_lang.status_changed'));

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {}
}
