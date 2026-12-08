
@extends('layouts.app')

@section('title', 'Search Results | JANO')

@section('content')

<section class="search-results-section">

    <div class="search-results-header">
        <p class="products-eyebrow">THE JANO COLLECTION</p>

        <h1>Search Results</h1>

        <p>Results for "{{ $query }}"</p>

        <span class="search-results-count">
            {{ $products->count() }} products found
        </span>
    </div>

    <div class="search-results-grid">

        @forelse ($products as $product)

            <a href="{{ route('products.show', $product->id) }}"
               class="search-results-card">

                <div class="search-results-image">
                    @if ($product->image)
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                        >
                    @endif
                </div>

                <div class="search-results-info">
                    <h3>{{ $product->name }}</h3>

                    <p>{{ $product->brand->name ?? '' }}</p>

                    <span>{{ number_format($product->price, 2) }} DT</span>
                </div>

            </a>

        @empty

            <div class="search-results-empty">
                <p>No products found for "{{ $query }}".</p>
            </div>

        @endforelse

    </div>

</section>

@endsection
