
@extends('layouts.app')

@section('title', 'Sign In | JANO')
@section('hideNavbar', true)
@section('content')

<section class="auth-section">

    <div class="auth-container">

        <div class="auth-header">
            <p>WELCOME BACK</p>
            <h1>Sign In</h1>
            <span>Access your JANO account.</span>
        </div>

        @if ($errors->any())
            <div class="auth-error-box">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="auth-form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="Enter your email" required>
            </div>

            <div class="auth-form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Enter your password" required>
            </div>

            <button type="submit" class="auth-submit-btn">
                SIGN IN
                <span>↗</span>
            </button>

        </form>

        <div class="auth-footer">

            <p>
                Don't have an account?
                <a href="{{ route('register') }}">Create Account</a>
            </p>

            <a href="{{ route('home') }}" class="auth-guest-link">
                CONTINUE AS GUEST →
            </a>

        </div>

    </div>

</section>

@endsection
