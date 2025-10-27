<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Enums\VerificationCodeType;
use App\Jobs\SendVerificationCodeEmail;
use App\Models\User;
use App\Models\VerificationCode;
use App\Support\VerificationCodeGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class LoginController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = (bool) $request->boolean('remember');
        $user = User::where('email', $credentials['email'])->first();
        if (!$user || !Auth::validate($credentials)) {
            return back()
                ->withErrors(['email' => 'The provided credentials are incorrect.'])
                ->onlyInput('email');
        }
        if (!$user->hasVerifiedEmail()) {
            $code = VerificationCodeGenerator::generate($user->id, VerificationCodeType::Registration);
            VerificationCode::create([
                'user_id' => $user->id,
                'code' => $code,
                'type' => VerificationCodeType::Registration->value,
                'expires_at' => now()->addMinutes(10),
            ]);
            SendVerificationCodeEmail::dispatch($user->id, $code, VerificationCodeType::Registration->value);
            session()->put('registration_intent_user_id', $user->id);
            return redirect()
                ->route('verify.registration.show')
                ->with('status', 'Please verify your email. We sent a code to ' . $user->email . '.');
        }

        $code = VerificationCodeGenerator::generate($user->id, VerificationCodeType::Login);

        VerificationCode::create([
            'user_id' => $user->id,
            'code' => $code,
            'type' => VerificationCodeType::Login->value,
            'expires_at' => now()->addMinutes(10),
        ]);

        SendVerificationCodeEmail::dispatch($user->id, $code, VerificationCodeType::Login->value);

        session()->put('login_intent_user_id', $user->id);
        session()->put('login_remember', $remember);

        return redirect()
            ->route('verify.login.show')
            ->with('status', 'We emailed you a 6-digit login code.');
    }

    public function destroy(\Illuminate\Http\Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'Logged out.');
    }
}
