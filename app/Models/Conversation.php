<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'is_group',
        'created_by'
    ];

    protected $casts = [
        'is_group' => 'boolean',
    ];

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }


    public function participantLinks(): HasMany
    {
        return $this->hasMany(ConversationParticipant::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'conversation_participants')
            ->using(ConversationParticipant::class)
            ->withPivot(['joined_at', 'last_read_message_id'])
            ->withTimestamps();
    }

    /** Latest message (uses a single subquery in SQL) */
    public function lastMessage()
    {
        return $this->hasOne(\App\Models\Message::class)->latestOfMany();
    }

    /** Scope: conversations that include a specific user */
    public function scopeForUser($query, int $userId)
    {
        return $query->whereHas('participants', fn($q) => $q->where('users.id', $userId));
    }

    /** Scope: attach an 'unread_count' column for a given user (no N+1) */
    public function scopeWithUnreadCountFor($query, int $userId)
    {
        return $query->selectSub(function ($q) use ($userId) {
            $q->from('messages as m')
                ->selectRaw('COUNT(*)')
                ->whereColumn('m.conversation_id', 'conversations.id')
                ->whereRaw(
                    'm.id > COALESCE( (SELECT cp.last_read_message_id
                                  FROM conversation_participants cp
                                  WHERE cp.conversation_id = conversations.id
                                    AND cp.user_id = ?), 0)',
                    [$userId]
                );
        }, 'unread_count');
    }

}
