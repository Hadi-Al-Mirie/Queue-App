@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="text-center mb-3">
                <i class="bi bi-box-arrow-in-right fs-2 text-primary"></i>
                <h1 class="h4 mb-1">Welcome back</h1>
                <p class="text-secondary mb-0">Enter your email and password to continue.</p>
            </div>

            @include('layouts.partials.flash')

            <form method="POST" action="{{ route('login') }}" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" name="email"
                        class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required
                        autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-2">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1"
                            {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    {{-- <a href="{{ route('password.request') }}" class="small">Forgot password?</a> --}}
                </div>

                <div class="d-grid">
                    <button class="btn btn-primary">
                        <i class="bi bi-shield-lock"></i> Login
                    </button>
                </div>
            </form>

            <div class="text-center mt-3">
                <span class="text-secondary">No account?</span>
                <a href="{{ route('register') }}">Create one</a>
            </div>
        </div>
    </div>
@endsection
