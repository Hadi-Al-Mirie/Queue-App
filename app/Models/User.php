<?php

namespace App\Models;

use App\Enums\VerificationCodeType;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * Mass assignment
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
    ];

    /**
     * Hidden when serialized
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casts
     */
    protected $casts = [
        'email_verified_at' => 'immutable_datetime',
        'password' => 'hashed', // Laravel 12 hashed cast
    ];

    /**
     * Relationships
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function verificationCodes(): HasMany
    {
        return $this->hasMany(VerificationCode::class);
    }

    /**
     * Convenience: latest code of each type
     */
    public function latestRegistrationCode(): HasOne
    {
        return $this->hasOne(VerificationCode::class)
            ->where('type', VerificationCodeType::Registration->value)
            ->latestOfMany('created_at');
    }

    public function latestLoginCode(): HasOne
    {
        return $this->hasOne(VerificationCode::class)
            ->where('type', VerificationCodeType::Login->value)
            ->latestOfMany('created_at');
    }

    /**
     * Accessors
     */
    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }
}
