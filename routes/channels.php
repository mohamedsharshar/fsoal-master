<?php

use App\Models\ChatUser;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat.{id}', function ($user, $id) {
    return ChatUser::where('chat_id', $id)->where('user_id', $user->id)->exists();
}, [
    'guards' => ['api'],
]);
