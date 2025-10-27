<?php

namespace App\Http\Controllers\Auth;

use App\Enums\VerificationCodeType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\VerifyCodeRequest;
use App\Jobs\SendVerificationCodeEmail;
use App\Models\User;
use App\Models\VerificationCode;
use App\Support\VerificationCodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifyCodeController extends Controller
{
    public function showRegistration(Request $request)
    {
        if (!$request->session()->has('registration_intent_user_id')) {
            return redirect()->route('register')->withErrors([
                'code' => 'Your verification session expired. Please register again.',
            ]);
        }

        return view('auth.verify-registration');
    }

    public function submitRegistration(VerifyCodeRequest $request): RedirectResponse
    {
        $userId = $request->session()->get('registration_intent_user_id');
        if (!$userId || !$user = User::find($userId)) {
            return redirect()->route('register')->withErrors([
                'code' => 'Your verification session expired. Please register again.',
            ]);
        }

        $code = VerificationCode::query()
            ->where('user_id', $user->id)
            ->ofType(VerificationCodeType::Registration)
            ->valid()
            ->where('code', $request->string('code'))
            ->first();

        if (!$code) {
            return back()->withErrors(['code' => 'Invalid or expired code.'])->withInput();
        }
        $code->markConsumed();
        if (is_null($user->email_verified_at)) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }
        $remember = (bool) $request->session()->pull('login_remember', false);
        Auth::login($user, $remember);
        $request->session()->forget('registration_intent_user_id');
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', 'Your email has been verified. Welcome!');
    }

    public function resendRegistration(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('registration_intent_user_id');
        if (!$userId || !$user = User::find($userId)) {
            return redirect()->route('register')->withErrors([
                'code' => 'Your verification session expired. Please register again.',
            ]);
        }
        $recent = VerificationCode::query()
            ->where('user_id', $user->id)
            ->ofType(VerificationCodeType::Registration)
            ->where('created_at', '>=', now()->subSeconds(60))
            ->exists();
        if ($recent) {
            return back()->withErrors(['code' => 'Please wait a moment before requesting another code.']);
        }
        $code = VerificationCodeGenerator::generate($user->id, VerificationCodeType::Registration);
        VerificationCode::create([
            'user_id' => $user->id,
            'code' => $code,
            'type' => VerificationCodeType::Registration->value,
            'expires_at' => now()->addMinutes(10),
        ]);
        SendVerificationCodeEmail::dispatch($user->id, $code, VerificationCodeType::Registration->value);
        return back()->with('status', 'A new verification code was sent to ' . $user->email . '.');
    }


    public function showLogin(Request $request)
    {
        if (!$request->session()->has('login_intent_user_id')) {
            return redirect()->route('login')->withErrors([
                'email' => 'Your login session expired. Please sign in again.',
            ]);
        }
        return view('auth.verify-login');
    }

    public function submitLogin(VerifyCodeRequest $request): RedirectResponse
    {
        $userId = $request->session()->get('login_intent_user_id');
        if (!$userId || !$user = User::find($userId)) {
            return redirect()->route('login')->withErrors([
                'email' => 'Your login session expired. Please sign in again.',
            ]);
        }

        $code = VerificationCode::query()
            ->where('user_id', $user->id)
            ->ofType(VerificationCodeType::Login)
            ->valid()
            ->where('code', $request->string('code'))
            ->first();

        if (!$code) {
            return back()->withErrors(['code' => 'Invalid or expired code.'])->withInput();
        }
        $code->markConsumed();
        $remember = (bool) $request->session()->pull('login_remember', false);
        Auth::login($user, $remember);
        $request->session()->forget('login_intent_user_id');
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'))->with('status', 'Logged in successfully.');
    }

    public function resendLogin(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('login_intent_user_id');
        if (!$userId || !$user = User::find($userId)) {
            return redirect()->route('login')->withErrors([
                'email' => 'Your login session expired. Please sign in again.',
            ]);
        }

        $recent = VerificationCode::query()
            ->where('user_id', $user->id)
            ->ofType(VerificationCodeType::Login)
            ->where('created_at', '>=', now()->subSeconds(60))
            ->exists();
        if ($recent) {
            return back()->withErrors(['code' => 'Please wait a moment before requesting another code.']);
        }
        $code = VerificationCodeGenerator::generate($user->id, VerificationCodeType::Login);
        VerificationCode::create([
            'user_id' => $user->id,
            'code' => $code,
            'type' => VerificationCodeType::Login->value,
            'expires_at' => now()->addMinutes(10),
        ]);
        SendVerificationCodeEmail::dispatch($user->id, $code, VerificationCodeType::Login->value);
        return back()->with('status', 'A new login code was sent to ' . $user->email . '.');
    }
}
