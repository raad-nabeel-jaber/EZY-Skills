<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('app', function ($user) {
    return true;
});

Broadcast::channel('user.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('chat-room.{roomId}', function ($user, $roomId) {
    return true;
});
