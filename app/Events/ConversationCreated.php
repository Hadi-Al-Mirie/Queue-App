<?php

namespace App\Events;

use App\Models\Conversation;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;

class ConversationCreated implements ShouldBroadcastNow
{
    use InteractsWithSockets, SerializesModels;

    public bool $afterCommit = true;

    public function __construct(public Conversation $conversation)
    {
        $this->conversation->loadMissing([
            'participants:id,first_name,last_name',
        ]);
    }

    public function broadcastOn(): array
    {
        $creatorId = (int) $this->conversation->created_by;

        $channels = [];
        // Notify all other participants
        foreach ($this->conversation->participants as $user) {
            if ((int) $user->id === $creatorId) {
                continue;
            }
            $channels[] = new PrivateChannel('user.' . $user->id);
        }

        return $channels;
    }

    public function broadcastAs(): string
    {
        return 'conversation.created';
    }

    public function broadcastWith(): array
    {
        return [
            'conversation' => [
                'id' => $this->conversation->id,
                'title' => $this->conversation->title,
                'is_group' => (bool) $this->conversation->is_group,
                'created_by' => (int) $this->conversation->created_by,
            ],
            'excerpt' => $this->conversation->title
                ? $this->conversation->title
                : 'New conversation',
        ];
    }
}