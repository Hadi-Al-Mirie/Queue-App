<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Users can view their own profile page.
     */
    public function view(User $user, User $model): bool
    {
        return $user->id === $model->id;
    }

    /**
     * Users can update their own profile (names, password, etc.).
     */
    public function update(User $user, User $model): bool
    {
        return $user->id === $model->id;
    }

    /**
     * We don't support deleting accounts in this app (return false by default).
     * Change if you add an account deletion flow.
     */
    public function delete(User $user, User $model): bool
    {
        return false;
    }
}