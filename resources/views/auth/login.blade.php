@extends('layouts.app')

@section('title', 'Sign In — Scholarship Application Tracker')

@section('content')
    <div class="auth-wrapper">
        <div class="card auth-card">
            <div class="auth-header">
                <h1 class="page-title">Sign In</h1>
                <p class="page-subtitle">Log in to access and manage scholarship applications.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-error" role="alert">
                    <strong>Unable to sign in:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="auth-form">
                @csrf

                <div class="form-group">
                    <label for="email" class="form-label">
                        Email Address <span class="required-mark">*</span>
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        placeholder="admin@scholarshiptracker.test"
                        autocomplete="email"
                        required
                        autofocus
                    >
                    @error('email')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        Password <span class="required-mark">*</span>
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >
                    @error('password')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <label class="checkbox-row">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    <span>Remember me on this device</span>
                </label>

                <button type="submit" class="btn btn-primary btn-block">Sign In</button>
            </form>

            <div class="demo-credentials">
                <strong>Demo Account:</strong><br>
                Email: <code>admin@scholarshiptracker.test</code><br>
                Password: <code>password123</code>
            </div>

            <div class="auth-footer">
                Need an account? <a href="{{ route('register') }}">Create one here</a>
            </div>
        </div>
    </div>
@endsection
