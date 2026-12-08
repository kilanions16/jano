
@extends('layouts.app')

@section('title', 'Checkout | JANO')

@section('content')

<section class="checkout-section">

    <div class="checkout-header">
        <p>THE JANO EXPERIENCE</p>
        <h1>Complete Your Order</h1>
        <span>Just one last step before your order is confirmed.</span>
    </div>

    <div class="checkout-container">

        <div class="checkout-form-container">

            <h2>Delivery Information</h2>

            <form action="{{ route('orders.store') }}" method="POST">
                @csrf

                <div class="checkout-field">
                    <label for="full_name">Full Name</label>
                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        value="{{ old('full_name', auth()->user()->name) }}"
                        required
                    >
                    @error('full_name')
                        <p class="checkout-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="checkout-field">
                    <label for="phone">Phone Number</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        required
                    >
                    @error('phone')
                        <p class="checkout-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="checkout-field">
                    <label for="address">Delivery Address</label>
                    <input
                        type="text"
                        id="address"
                        name="address"
                        value="{{ old('address') }}"
                        required
                    >
                    @error('address')
                        <p class="checkout-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="checkout-field">
                    <label for="city">City</label>
                    <input
                        type="text"
                        id="city"
                        name="city"
                        value="{{ old('city') }}"
                        required
                    >
                    @error('city')
                        <p class="checkout-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="checkout-submit-btn">
                    Confirm Order
                </button>

            </form>

        </div>

        <div class="checkout-summary">

            <h2>Order Summary</h2>

            @foreach ($cartItems as $item)
                <div class="checkout-summary-item">
                    <div>
                        <h3>{{ $item->name }}</h3>
                        <p>Quantity: {{ $item->pivot->quantity }}</p>
                    </div>

                    <span>
                        {{ number_format($item->price * $item->pivot->quantity, 2) }} DT
                    </span>
                </div>
            @endforeach

            <div class="checkout-total">
                <span>Total</span>
                <strong>{{ number_format($total, 2) }} DT</strong>
            </div>

            <a href="{{ route('cart.index') }}" class="checkout-back-link">
                ← Back to Shopping Bag
            </a>

        </div>

    </div>

</section>

@endsection
