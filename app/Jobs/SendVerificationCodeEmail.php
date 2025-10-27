<?php

namespace App\Jobs;

use App\Mail\VerificationCodeMail;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendVerificationCodeEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $userId,
        public string $code,
        public string $type // 'registration' | 'login'
    ) {
    }

    public function handle(): void
    {
        $user = User::find($this->userId);
        if (!$user) {
            return;
        }

        Mail::to($user->email)->queue(
            new VerificationCodeMail(
                recipientName: trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: $user->email,
                code: $this->code,
                type: $this->type
            )
        );
    }
}