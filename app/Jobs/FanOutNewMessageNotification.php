<?php

namespace App\Jobs;

use App\Models\Conversation;
use App\Models\Message;
use App\Notifications\NewMessageNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class FanOutNewMessageNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Message $message)
    {
    }

    public function handle(): void
    {
        $message = $this->message->loadMissing('conversation:id', 'sender:id');

        /** @var Conversation $conversation */
        $conversation = $message->conversation()->with('participants:id')->first();

        $recipientIds = $conversation->participants
            ->pluck('id')
            ->reject(fn($id) => (int) $id === (int) $message->sender_id);

        foreach ($recipientIds as $userId) {
            optional(\App\Models\User::find($userId))
                    ?->notify(new NewMessageNotification($message));
        }
    }
}