<?php

namespace App\Http\Controllers;

use App\Events\ConversationCreated;
use App\Events\MessageRead;
use App\Http\Requests\messages\AddParticipantsRequest;
use App\Http\Requests\messages\StoreConversationRequest;
use App\Http\Requests\messages\UpdateConversationRequest;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Message;

class ConversationController extends Controller
{
    /**
     * List the current user's conversations with last message & unread counts.
     */
    public function index()
    {
        $user = Auth::user();
        $uid = (int) $user->id;

        $conversations = Conversation::query()
            ->select('conversations.*')
            ->forUser($uid)
            ->with([
                'participants:id,first_name,last_name',
                'lastMessage.sender:id,first_name,last_name', // single latest message with sender
            ])
            // Add a sortable virtual column for latest message timestamp
            ->selectSub(
                Message::select('created_at')
                    ->whereColumn('messages.conversation_id', 'conversations.id')
                    ->latest('id')
                    ->limit(1),
                'last_message_at'
            )
            // Attach unread_count without N+1
            ->withUnreadCountFor($uid)
            ->orderByDesc('last_message_at')
            ->get();

        // Keep view compatibility with the existing partial that expects 'last_message'
        $conversations->each(function (Conversation $c) {
            $c->setAttribute('last_message', $c->lastMessage);
        });

        return view('conversations.index', [
            'conversations' => $conversations,
        ]);
    }


    /**
     * Show "new conversation" form (we'll render a searchable user picker in Step 7).
     */
    public function create()
    {
        $users = User::query()
            ->whereKeyNot(Auth::id())
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get(['id', 'first_name', 'last_name']);

        $this->authorize('create', Conversation::class);

        return view('conversations.create', [
            'users' => $users,
        ]);
    }

    /**
     * Store a new 1-to-1 or group conversation.
     */
    public function store(StoreConversationRequest $request)
    {
        $user = Auth::user();

        $conversation = DB::transaction(function () use ($request, $user) {
            $conversation = new Conversation();
            $conversation->title = $request->isGroup() ? $request->title() : null;
            $conversation->is_group = $request->isGroup();
            $conversation->created_by = $user->id;
            $conversation->save();

            $participantIds = array_unique(array_merge([$user->id], $request->participants()));

            // Attach creator + participants; pivot has last_read_message_id (null initially)
            $conversation->participants()->sync($participantIds);

            return $conversation->fresh(['participants:id,first_name,last_name']);
        });

        // Let other participants know a conversation was created
        broadcast(new ConversationCreated($conversation))->toOthers();

        return redirect()
            ->route('conversations.show', $conversation)
            ->with('status', 'Conversation created.');
    }

    /**
     * Show a conversation with paginated messages.
     */
    public function show(Conversation $conversation, Request $request)
    {
        $this->authorize('view', $conversation);

        // Participants & messages
        $conversation->loadMissing('participants:id,first_name,last_name');

        $messages = $conversation->messages()
            ->with('sender:id,first_name,last_name')
            ->orderBy('id', 'asc')
            ->paginate(30);

        // My last read id for the "unread" divider
        $myPivot = $conversation->participants()
            ->where('users.id', Auth::id())
            ->first()?->pivot;

        $lastReadMessageId = $myPivot?->last_read_message_id;

        $readMap = $conversation->participants()
            ->pluck('conversation_participants.last_read_message_id', 'users.id')
            ->toArray();

        return view('conversations.show', [
            'conversation' => $conversation,
            'messages' => $messages,
            'lastReadMessageId' => $lastReadMessageId,
            'readMap' => $readMap,
        ]);
    }


    /**
     * Rename a group conversation (creator only).
     */
    public function update(UpdateConversationRequest $request, Conversation $conversation)
    {
        $this->authorize('update', $conversation);

        $conversation->update([
            'title' => $request->validated('title'),
        ]);

        return back()->with('status', 'Conversation renamed.');
    }

    /**
     * Add participants to a group conversation (creator only).
     */
    public function addParticipants(AddParticipantsRequest $request, Conversation $conversation)
    {
        $this->authorize('addParticipants', $conversation);

        $conversation->participants()->syncWithoutDetaching($request->participants());

        return back()->with('status', 'Participants added.');
    }

    /**
     * Remove a participant (creator can remove anyone; a user can remove themselves).
     */
    public function removeParticipant(Request $request, Conversation $conversation, User $user)
    {
        $this->authorize('removeParticipant', [$conversation, $user]);

        $conversation->participants()->detach($user->id);

        // If current user left, send them back to conversations list
        if ((int) $user->id === (int) Auth::id()) {
            return redirect()->route('conversations.index')->with('status', 'You left the conversation.');
        }

        return back()->with('status', 'Participant removed.');
    }

    /**
     * Mark conversation as read for the current user and broadcast read receipt.
     */
    public function markRead(Conversation $conversation)
    {
        $this->authorize('markRead', $conversation);

        $lastMessageId = (int) $conversation->messages()->latest('id')->value('id');

        $conversation->participants()->updateExistingPivot(Auth::id(), [
            'last_read_message_id' => $lastMessageId ?: null,
            'updated_at' => now(),
        ]);

        broadcast(new MessageRead($conversation->id, Auth::id(), $lastMessageId ?: null))->toOthers();

        return response()->noContent();
    }
}
