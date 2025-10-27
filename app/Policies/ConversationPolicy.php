<?php

namespace App\Policies;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ConversationPolicy
{
    use HandlesAuthorization;

    /**
     * Can the user list conversations? (Controller will filter to theirs.)
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * A user can view a conversation if they participate in it (or own it).
     */
    public function view(User $user, Conversation $conversation): bool
    {
        return $this->isParticipant($user, $conversation) || $this->isOwner($user, $conversation);
    }

    /**
     * Any authenticated user may create a conversation.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Only the creator may update (e.g., rename) a GROUP conversation.
     */
    public function update(User $user, Conversation $conversation): bool
    {
        return $this->isOwner($user, $conversation) && (bool) $conversation->is_group;
    }

    /**
     * Only the creator may delete a conversation.
     */
    public function delete(User $user, Conversation $conversation): bool
    {
        return $this->isOwner($user, $conversation);
    }

    /**
     * Only the creator of a GROUP conversation may add participants.
     */
    public function addParticipants(User $user, Conversation $conversation): bool
    {
        return $this->isOwner($user, $conversation) && (bool) $conversation->is_group;
    }

    /**
     * A participant can remove themselves; the creator of a GROUP can remove anyone.
     * When authorizing from the controller, pass the target user as the 3rd argument:
     * $this->authorize('removeParticipant', [$conversation, $targetUser]);
     */
    public function removeParticipant(User $user, Conversation $conversation, ?User $target = null): bool
    {
        $target = $target ?: $user;

        $selfLeaving = $user->id === $target->id && $this->isParticipant($user, $conversation);
        $ownerKicking = $this->isOwner($user, $conversation) && (bool) $conversation->is_group;

        return $selfLeaving || $ownerKicking;
    }

    /**
     * A user can send messages only if they are a participant.
     */
    public function sendMessage(User $user, Conversation $conversation): bool
    {
        return $this->isParticipant($user, $conversation);
    }

    /**
     * A user can mark a conversation as read only if they are a participant.
     */
    public function markRead(User $user, Conversation $conversation): bool
    {
        return $this->isParticipant($user, $conversation);
    }

    /**
     * Helpers
     */
    private function isParticipant(User $user, Conversation $conversation): bool
    {
        if ($conversation->relationLoaded('participants')) {
            return $conversation->participants->contains('id', $user->id);
        }

        return $conversation->participants()
            ->where('user_id', $user->id)
            ->exists();
    }

    private function isOwner(User $user, Conversation $conversation): bool
    {
        return (int) $conversation->created_by === (int) $user->id;
    }
}