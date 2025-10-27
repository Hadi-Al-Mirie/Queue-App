<?php

namespace App\Http\Controllers;

use App\Events\MessageCreated;
use App\Events\MessageDeleted;
use App\Events\MessageUpdated;
use App\Http\Requests\messages\StoreMessageRequest;
use App\Http\Requests\messages\UpdateMessageRequest;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    /**
     * Store a new message in the given conversation.
     */
    public function store(StoreMessageRequest $request, Conversation $conversation)
    {
        // Authorization handled by StoreMessageRequest via ConversationPolicy@sendMessage

        $message = DB::transaction(function () use ($request, $conversation) {
            $message = new Message();
            $message->conversation_id = $conversation->id;
            $message->sender_id = Auth::id();
            $message->body = $request->messageBody();
            $message->attachments = $request->attachmentPayload(); // nullable array/json
            $message->save();

            // Sender has implicitly read up to their own last message
            $conversation->participants()->updateExistingPivot(Auth::id(), [
                'last_read_message_id' => $message->id,
                'updated_at' => now(),
            ]);

            return $message->loadMissing(['sender:id,first_name,last_name']);
        });

        // Broadcast to presence channel + private user channels (toast payload handled by event)
        broadcast(new MessageCreated($message))->toOthers();

        if ($request->wantsJson()) {
            return response()->json([
                'message' => [
                    'id' => $message->id,
                    'conversation_id' => $message->conversation_id,
                    'body' => $message->body,
                    'attachments' => $message->attachments,
                    'sender' => [
                        'id' => $message->sender->id,
                        'name' => $message->sender->full_name,
                    ],
                    'created_at' => optional($message->created_at)->toIso8601String(),
                ],
            ], Response::HTTP_CREATED);
        }

        // Non-AJAX fallback
        return redirect()
            ->route('conversations.show', $conversation)
            ->with('status', 'Message sent.');
    }

    /**
     * Update an existing message (author only).
     */
    public function update(UpdateMessageRequest $request, Message $message)
    {
        // Authorization handled by UpdateMessageRequest via MessagePolicy@update

        $message->update([
            'body' => $request->validated('body'),
        ]);

        broadcast(new MessageUpdated($message))->toOthers();

        if ($request->wantsJson()) {
            return response()->json([
                'message' => [
                    'id' => $message->id,
                    'body' => $message->body,
                    'updated_at' => optional($message->updated_at)->toIso8601String(),
                ],
            ]);
        }

        return back()->with('status', 'Message updated.');
    }

    /**
     * Delete a message (author or conversation owner).
     */
    public function destroy(Request $request, Message $message)
    {
        $this->authorize('delete', $message);

        $conversationId = (int) $message->conversation_id;
        $messageId = (int) $message->id;

        $message->delete();

        broadcast(new MessageDeleted($messageId, $conversationId))->toOthers();

        if ($request->wantsJson()) {
            return response()->noContent();
        }

        return back()->with('status', 'Message deleted.');
    }
}
