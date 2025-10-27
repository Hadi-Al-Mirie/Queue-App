<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\User;
use App\Models\Conversation;

Broadcast::channel('user.{id}', function (User $user, int $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('conversation.{conversation}', function (User $user, Conversation $conversation) {
    $isParticipant = $conversation->participants()
        ->where('user_id', $user->id)
        ->exists();

    if (!$isParticipant) {
        return false;
    }
    return [
        'id' => $user->id,
        'name' => $user->full_name,
    ];
});
