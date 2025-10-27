<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Conversation;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.partials.sidebar', function ($view) {
            $user = Auth::user();
            $total = 0;

            if ($user) {
                $total = Conversation::forUser($user->id)
                    ->withUnreadCountFor($user->id) // added in Step 11
                    ->get()
                    ->sum('unread_count');
            }

            $view->with('messengerUnreadTotal', (int) $total);
        });
    }
}
