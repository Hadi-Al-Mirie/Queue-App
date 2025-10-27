<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;

class MessageCreated implements ShouldBroadcastNow
{
    use InteractsWithSockets, SerializesModels;

    public bool $afterCommit = true;

    public function __construct(public Message $message)
    {
        // Ensure required relations are available for payload
        $this->message->loadMissing([
            'sender:id,first_name,last_name',
            'conversation:id,is_group,created_by',
        ]);
    }

    public function broadcastOn(): array
    {
        $channels = [
            new PresenceChannel('conversation.' . $this->message->conversation_id),
        ];

        // Also notify each recipient on their private user channel for toast notifications
        $recipientIds = $this->message->conversation
            ->participants()
            ->where('users.id', '!=', $this->message->sender_id)
            ->pluck('users.id')
            ->all();

        foreach ($recipientIds as $id) {
            $channels[] = new PrivateChannel('user.' . $id);
        }

        return $channels;
    }

    public function broadcastAs(): string
    {
        return 'message.created';
    }

    public function broadcastWith(): array
    {
        $sender = $this->message->sender;

        return [
            'message' => [
                'id' => $this->message->id,
                'conversation_id' => $this->message->conversation_id,
                'sender' => [
                    'id' => $sender?->id,
                    'name' => $sender?->full_name, // accessor on User
                ],
                'body' => $this->message->body,
                'attachments' => $this->message->attachments,
                'created_at' => optional($this->message->created_at)->toIso8601String(),
            ],
            // For toast popups
            'sender_name' => $sender?->full_name,
            'excerpt' => self::excerpt($this->message->body, 120),
            'conversation_id' => $this->message->conversation_id,
        ];
    }

    private static function excerpt(?string $text, int $limit = 120): string
    {
        $text = trim(preg_replace('/\s+/', ' ', (string) $text));
        if (mb_strlen($text) <= $limit) {
            return $text;
        }
        return rtrim(mb_substr($text, 0, $limit - 1)) . '…';
    }
}