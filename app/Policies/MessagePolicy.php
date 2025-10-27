<?php

namespace App\Policies;

use App\Models\Message;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class MessagePolicy
{
    use HandlesAuthorization;

    /**
     * A message is visible to any participant in its conversation.
     */
    public function view(User $user, Message $message): bool
    {
        $conversation = $message->conversation;

        if ($conversation->relationLoaded('participants')) {
            return $conversation->participants->contains('id', $user->id);
        }

        return $conversation->participants()
            ->where('user_id', $user->id)
            ->exists();
    }

    /**
     * Only the author can edit their message.
     * (If you want an edit window later, we can add a time check here.)
     */
    public function update(User $user, Message $message): bool
    {
        return (int) $message->sender_id === (int) $user->id;
    }

    /**
     * The author can delete; the conversation creator can also moderate.
     */
    public function delete(User $user, Message $message): bool
    {
        if ((int) $message->sender_id === (int) $user->id) {
            return true;
        }

        $conversation = $message->conversation;
        return (int) $conversation->created_by === (int) $user->id;
    }
}