
@extends('layouts.app')

@section('title', 'My Account | JANO')

@section('content')

<section class="account-page">

    <div class="account-header">
        <p>WELCOME TO JANO</p>
        <h1>My Account</h1>
        <span>Manage your personal information.</span>
    </div>

    <div class="account-card">

        <div class="account-card-header">
            <h2>Personal Information</h2>
            <span>ACCOUNT DETAILS</span>
        </div>

        <div class="account-info">
            <div>
                <label>Full Name</label>
                <p>{{ $user->name }}</p>
            </div>

            <div>
                <label>Email Address</label>
                <p>{{ $user->email }}</p>
            </div>

            <div>
                <label>Member Since</label>
                <p>{{ $user->created_at->format('d F Y') }}</p>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="account-logout-btn">
                Logout
            </button>
        </form>

    </div>

</section>

@endsection
