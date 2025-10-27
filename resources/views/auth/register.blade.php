@extends('layouts.guest')

@section('title', 'Create account')

@section('content')
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <div class="text-center mb-3">
                <i class="bi bi-person-plus fs-2 text-primary"></i>
                <h1 class="h4 mb-1">Create an account</h1>
                <p class="text-secondary mb-0">Sign up to post and receive updates.</p>
            </div>

            @include('layouts.partials.flash')

            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="first_name" class="form-label">First name</label>
                        <input id="first_name" type="text" name="first_name"
                            class="form-control @error('first_name') is-invalid @enderror" value="{{ old('first_name') }}"
                            required autofocus>
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="last_name" class="form-label">Last name</label>
                        <input id="last_name" type="text" name="last_name"
                            class="form-control @error('last_name') is-invalid @enderror" value="{{ old('last_name') }}"
                            required>
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email"
                            class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" name="password"
                            class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="password_confirmation" class="form-label">Confirm password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control"
                            required>
                    </div>

                    <div class="col-12 d-grid mt-2">
                        <button class="btn btn-primary">
                            <i class="bi bi-person-check"></i> Create account
                        </button>
                    </div>
                </div>
            </form>

            <div class="text-center mt-3">
                <span class="text-secondary">Already have an account?</span>
                <a href="{{ route('login') }}">Log in</a>
            </div>
        </div>
    </div>
@endsection
