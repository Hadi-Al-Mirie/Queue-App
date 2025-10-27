<?php

namespace App\Policies;

use App\Models\User;
use App\Models\VerificationCode;

class VerificationCodePolicy
{
    /**
     * Users may request a new code for themselves (in-app flow after login/password check).
     */
    public function create(User $user): bool
    {
        return isset($user->id);
    }

    /**
     * Only the owner of the code can consume it.
     */
    public function consume(User $user, VerificationCode $code): bool
    {
        return $user->id === $code->user_id;
    }

    /**
     * Prevent others from seeing a user's codes.
     */
    public function view(User $user, VerificationCode $code): bool
    {
        return $user->id === $code->user_id;
    }
}