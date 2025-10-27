<?php

namespace App\Models;

use App\Enums\VerificationCodeType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class VerificationCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'code',
        'type',
        'expires_at',
        'consumed_at',
    ];

    protected $casts = [
        'type' => VerificationCodeType::class,    // backed enum cast (string)
        'expires_at' => 'immutable_datetime',
        'consumed_at' => 'immutable_datetime',
    ];

    /**
     * Relationships
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scopes
     */
    public function scopeOfType(Builder $query, VerificationCodeType|string $type): Builder
    {
        $value = $type instanceof VerificationCodeType ? $type->value : $type;
        return $query->where('type', $value);
    }

    public function scopeNotConsumed(Builder $query): Builder
    {
        return $query->whereNull('consumed_at');
    }

    public function scopeNotExpired(Builder $query): Builder
    {
        return $query->where('expires_at', '>', now());
    }

    public function scopeValid(Builder $query): Builder
    {
        return $query->notConsumed()->notExpired();
    }

    /**
     * Helpers
     */
    public function markConsumed(): void
    {
        $this->forceFill(['consumed_at' => now()])->save();
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }
}