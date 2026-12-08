@extends('layouts.app')

@section('title', 'Contact | JANO')

@section('content')

<section class="contact-section">

    @if (session('success'))
        <div class="contact-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="contact-header">
        <p class="contact-eyebrow">GET IN TOUCH</p>
        <h1>Let's Talk.</h1>
        
    </div>

    <div class="contact-container">

        <div class="contact-info">
            <p class="contact-eyebrow">CONTACT JANO</p>
            <h2>We're Here<br>To Help.</h2>

           
        </div>

        <div class="contact-form-container">

            <form action="{{ route('contact.store') }}" method="POST">
                @csrf

                <div class="contact-form-group">
                    <label for="name">Full Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        required
                    >
                    @error('name')
                        <small class="contact-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="contact-form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email"
                        required
                    >
                    @error('email')
                        <small class="contact-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="contact-form-group">
                    <label for="subject">Subject</label>
                    <input
                        type="text"
                        id="subject"
                        name="subject"
                        value="{{ old('subject') }}"
                        placeholder="What is your message about?"
                        required
                    >
                    @error('subject')
                        <small class="contact-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="contact-form-group">
                    <label for="message">Message</label>
                    <textarea
                        id="message"
                        name="message"
                        rows="5"
                        placeholder="Write your message here..."
                        required
                    >{{ old('message') }}</textarea>
                    @error('message')
                        <small class="contact-error">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="contact-submit-btn">
                    SEND MESSAGE
                    <span>↗</span>
                </button>

            </form>

        </div>

    </div>

</section>

@endsection
