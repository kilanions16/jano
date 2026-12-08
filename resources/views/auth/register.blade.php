
@extends('layouts.app')

@section('title', 'Create Account | JANO')
@section('hideNavbar', true)
@section('content')

<section class="auth-section">

    <div class="auth-container">

        <div class="auth-header">
            <p>WELCOME TO JANO</p>
            <h1>Create Your Account</h1>
            <span>Join JANO and discover our collections.</span>
        </div>

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <div class="auth-form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name"
                       value="{{ old('name') }}"
                       placeholder="Enter your full name" required>

                @error('name')
                    <small class="auth-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="auth-form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="Enter your email" required>

                @error('email')
                    <small class="auth-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="auth-form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="At least 8 characters" required>

                @error('password')
                    <small class="auth-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="auth-form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation"
                       name="password_confirmation"
                       placeholder="Confirm your password" required>
            </div>

            <button type="submit" class="auth-submit-btn">
                CREATE ACCOUNT
                <span>↗</span>
            </button>

        </form>

        <div class="auth-footer">
            <p>Already have an account?
                <a href="{{ route('login') }}">Sign In</a>
            </p>
        </div>

    </div>

</section>

@endsection
