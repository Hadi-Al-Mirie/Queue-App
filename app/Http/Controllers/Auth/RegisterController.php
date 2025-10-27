<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Support\VerificationCodeGenerator;
use App\Enums\VerificationCodeType;
use App\Models\VerificationCode;
use App\Jobs\SendVerificationCodeEmail;
class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request)
    {
        $data = $request->validated();
        $user = User::create($data);
        $code = VerificationCodeGenerator::generate($user->id, VerificationCodeType::Registration);
        VerificationCode::create([
            'user_id' => $user->id,
            'code' => $code,
            'type' => VerificationCodeType::Registration->value,
            'expires_at' => now()->addMinutes(10),
        ]);
        SendVerificationCodeEmail::dispatch(
            userId: $user->id,
            code: $code,
            type: VerificationCodeType::Registration->value
        );
        session()->put('registration_intent_user_id', $user->id);
        return redirect()
            ->route('verify.registration.show')
            ->with('status', 'We sent a 6-digit code to ' . $user->email . '. Enter it below to verify your email.');
    }
}
