<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(public Message $message)
    {
    }

    public function broadcastOn(): array
    {
        return [new PresenceChannel('conversation.' . $this->message->conversation_id)];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        $m = $this->message->loadMissing('sender:id,first_name,last_name');

        return [
            'id' => $m->id,
            'conversation_id' => $m->conversation_id,
            'body' => $m->body,
            'attachments' => $m->attachments,
            'created_at' => $m->created_at?->toISOString(),
            'sender' => [
                'id' => $m->sender_id,
                'name' => trim(($m->sender->first_name ?? '') . ' ' . ($m->sender->last_name ?? '')) ?: ($m->sender->name ?? 'User'),
            ],
        ];
    }
}