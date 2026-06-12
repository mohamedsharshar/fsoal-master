<?php

namespace Modules\Api\Http\Controllers;

use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Http\Resources\ChatCollection;
use App\Http\Resources\MessageCollection;
use App\Models\Chat;
use App\Models\ChatUser;
use App\Models\Message;
use App\Models\MessageUserStatus;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $requestedLocale = strtolower((string) $request->header('lang'));

        $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');

        App::setLocale($locale);

        $auth = Auth::guard('api')->user();

        $query = Chat::query()
            ->with([
                'last_message',
            ])
            ->whereHas('users', fn($q) => $q->where('id', $auth->id));

        $results = $query->paginate(10);

        if ($results->isEmpty()) {
            return $this->error((object) [], __('ms_lang.no_results_found'));
        }

        return $this->success(new ChatCollection($results));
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
        $requestedLocale = strtolower((string) $request->header('lang'));

        $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');

        App::setLocale($locale);

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return $this->error((object) [], $validator->errors()->first());
        }

        $auth = Auth::guard('api')->user();

        $chat = Chat::create([
            'is_group' => 0,
            'name' => 'New chat',
            'avatar' => null,
        ]);

        ChatUser::create([
            'user_id' => $auth->id,
        ]);
    }

    public function messageStore(Request $request)
    {
        $requestedLocale = strtolower((string) $request->header('lang'));

        $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');

        App::setLocale($locale);

        $validator = Validator::make($request->all(), [
            'chat_id' => 'required_without:reciver_id|exists:chats,id',
            'reciver_id' => 'required_without:chat_id|exists:users,id',
            'body' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->error((object) [], $validator->errors()->first());
        }

        $data = $validator->getData();

        $auth = Auth::guard('api')->user();

        $chat = $this->checkForChatOrCreate($data);

        if (!$chat) {
            return $this->error((object) [], __('ms_lang.chat_not_found'));
        }

        $message = Message::create([
            'chat_id' => $chat->id,
            'sender_id' => $auth->id,
            'body' => $data['body'],
        ]);

        MessageUserStatus::create([
            'message_id' => $message->id,
            'user_id' => $data['reciver_id'],
            'status' => Message::STATUS_SENT,
        ]);

        broadcast(new MessageSent($message))->toOthers();

        return $this->success($message, __('ms_lang.Message sent successfully'));
    }

    /**
     * Show the specified resource.
     */
    public function show(Request $request)
    {
        $requestedLocale = strtolower((string) $request->header('lang'));

        $locale = in_array($requestedLocale, ['ar', 'en']) ? $requestedLocale : config('app.locale');

        App::setLocale($locale);

        $validator = Validator::make($request->all(), [
            'chat_id' => 'required_without:reciver_id|exists:chats,id',
            'reciver_id' => 'required_without:chat_id|exists:users,id',
        ]);

        if ($validator->fails()) {
            return $this->error((object) [], $validator->errors()->first());
        }

        $data = $validator->getData();
        $auth = Auth::guard('api')->user();

        $chat = $this->checkForChatOrCreate($data);

        if (!$chat) {
            return $this->error((object) [], __('ms_lang.chat_not_found'));
        }

        $query = $chat->messages()
            ->with([
                'sender'
            ]);

        $results = $query->paginate(15);

        if ($results->isEmpty()) {
            return $this->success((object) [], __('ms_lang.no_results_found'));
        }

        return $this->success(new MessageCollection($results));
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

    public function checkForChatOrCreate(array $data): Chat|null
    {
        $auth = Auth::guard('api')->user();
        if ($data['chat_id']) {

            $chat = Chat::find($data['chat_id']);

            return $chat;
        } else if ($data['reciver_id']) {
            $chat = Chat::whereHas('users', fn($q) => $q->where('id', $data['reciver_id']))
                ->whereHas('users', fn($q) => $q->where('id', $auth->id))
                ->first();

            if (!$chat) {
                $chat = Chat::create([
                    'is_group' => false,
                    'name' => 'Chat between ' . $auth->name . ' and ' . User::find($data['reciver_id'])->name,
                ]);

                $chat->users()->syncWithoutDetaching([
                    $auth->id,
                    $data['reciver_id']
                ]);
            }

            return $chat;
        } else {
            return null;
        }
    }
}
