@extends('layouts.guest')
@section('title', 'Verify your email')
@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h1 class="h5 mb-2">Verify your email</h1>
            <p class="text-secondary">We sent a 6-digit code to your email. Enter it below to confirm your account.</p>
            @include('layouts.partials.flash')
            <form method="POST" action="{{ route('verify.registration.submit') }}">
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
                    <button class="btn btn-primary"><i class="bi bi-check2-circle"></i> Verify</button>
                    <a class="btn btn-outline-secondary" href="{{ route('verify.registration.resend') }}">
                        <i class="bi bi-arrow-clockwise"></i> Resend code
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
