@extends('layouts.guest')

@section('title', 'Enter login code')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h1 class="h5 mb-2">Enter your login code</h1>
            <p class="text-secondary">We sent a 6-digit code to your email. Enter it to finish signing in.</p>

            @include('layouts.partials.flash')

            <form method="POST" action="{{ route('verify.login.submit') }}">
                @csrf
                <div class="mb-3">
                    <label for="code" class="form-label">Verification code</label>
                    <input id="code" type="text" inputmode="numeric" pattern="[0-9]*" name="code"
                        class="form-control @error('code') is-invalid @enderror" placeholder="123456" required autofocus>
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid gap-2">
                    <button class="btn btn-primary"><i class="bi bi-unlock"></i> Verify &amp; Login</button>
                    <a class="btn btn-outline-secondary" href="{{ route('verify.login.resend') }}">
                        <i class="bi bi-arrow-clockwise"></i> Resend code
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
