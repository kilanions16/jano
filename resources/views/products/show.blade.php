
@extends('layouts.app')

@section('title', $product->name . ' | JANO')

@section('content')

<section class="product-details">

    <div class="product-details-image">

        @if ($product->image)
            <img
                src="{{ asset('storage/' . $product->image) }}"
                alt="{{ $product->name }}"
            >
        @else
            <div class="product-image-placeholder">
                <span>JANO.</span>
            </div>
        @endif

    </div>

    <div class="product-details-info">

        <p class="product-details-brand">
            {{ $product->brand->name ?? $product->brand }}
        </p>

        <h1>{{ $product->name }}</h1>

        <p class="product-details-category">
            {{ $product->category->name }}
        </p>

        <p class="product-details-description">
            {{ $product->description }}
        </p>

        <p class="product-details-target">
            {{ $product->target }}
        </p>

        <p class="product-details-price">
            {{ $product->price }} TND
        </p>

        <div class="product-details-actions">

            @if (auth()->check())

                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf

                    <button type="submit" class="product-add-btn">
                        Add to Bag
                    </button>
                </form>

            @else

                <a href="{{ route('login') }}" class="product-add-btn">
                    Login to Add to Bag
                </a>

            @endif

            <a href="{{ route('categories.show', $product->category_id) }}"
               class="product-back-btn">
                Back to Collection
            </a>

        </div>

    </div>

</section>

@endsection
