<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\User;
use App\Models\VerificationCode;
use App\Policies\PostPolicy;
use App\Policies\UserPolicy;
use App\Policies\VerificationCodePolicy;
use App\Policies\ConversationPolicy;
use App\Policies\MessagePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Post::class => PostPolicy::class,
        VerificationCode::class => VerificationCodePolicy::class,
        User::class => UserPolicy::class,
        Conversation::class => ConversationPolicy::class,
        Message::class => MessagePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
