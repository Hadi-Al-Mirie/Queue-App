<?php

namespace App\Jobs;

use App\Mail\PostSummaryMail;
use App\Models\Post;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class BroadcastPostJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $postId)
    {
    }

    public function handle(): void
    {
        $post = Post::with('author')->find($this->postId);

        if (!$post) {
            return;
        }

        // All verified users except the author
        User::whereNotNull('email_verified_at')
            ->whereKeyNot($post->user_id)
            ->select('id', 'email', 'first_name', 'last_name')
            ->chunkById(200, function ($users) use ($post) {
                foreach ($users as $user) {
                    Mail::to($user->email)->queue(
                        new PostSummaryMail(
                            recipientName: trim(($user->first_name . ' ' . $user->last_name)) ?: $user->email,
                            postId: $post->id,
                            postTitle: $post->title,
                            postSummary: $post->summary,
                            authorName: $post->author?->full_name ?? $post->author?->email ?? 'Someone',
                        )
                    );
                }
            });
    }
}
