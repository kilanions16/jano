
@extends('layouts.app')

@section('title', 'Shopping Bag | JANO')

@section('content')

<section class="cart-section">

    <div class="cart-header">
        <p>THE JANO EXPERIENCE</p>
        <h1>Your Shopping Bag</h1>
        <span>{{ $cartItems->count() }} items</span>
    </div>

    {{-- Message de succès --}}
    @if (session('success'))
        <div class="cart-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Message d'erreur --}}
    @if (session('error'))
        <div class="cart-error">
            {{ session('error') }}
        </div>
    @endif

    @if ($cartItems->isEmpty())

        <div class="cart-empty">
            <h2>Your bag is empty</h2>
            <p>Discover our eyewear collections.</p>

            <a href="{{ route('home') }}">
                Continue Shopping
            </a>
        </div>

    @else

        @php
            $total = 0;
        @endphp

        @foreach ($cartItems as $item)

            @php
                $subtotal = $item->price * $item->pivot->quantity;
                $total += $subtotal;
            @endphp

            <div class="cart-item">

                <div class="cart-item-image">
                    @if ($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}"
                             alt="{{ $item->name }}">
                    @endif
                </div>

                <div class="cart-item-details">

                    <h3>{{ $item->name }}</h3>

                    <p>{{ $item->brand->name ?? '' }}</p>

                    <span>{{ number_format($item->price, 2) }} DT</span>

                    <form action="{{ route('cart.update', $item->id) }}"
                          method="POST">

                        @csrf

                        <label>Quantity</label>

                        <input type="number"
                               name="quantity"
                               value="{{ $item->pivot->quantity }}"
                               min="1">

                        <button type="submit">Update</button>

                    </form>

                    <form action="{{ route('cart.remove', $item->id) }}"
                          method="POST">

                        @csrf

                        <button type="submit">Remove</button>

                    </form>

                </div>

                <div class="cart-item-subtotal">
                    {{ number_format($subtotal, 2) }} DT
                </div>

            </div>

        @endforeach

        <div class="cart-summary">

            <p>Total</p>

            <h2>{{ number_format($total, 2) }} DT</h2>

            <a href="{{ route('orders.create') }}"
               class="cart-checkout-btn">
                Proceed to Checkout
            </a>

        </div>

    @endif

</section>

@endsection
