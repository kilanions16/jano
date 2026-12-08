
@extends('layouts.app')

@section('title', 'Home | JANO')

@section('content')

<!-- Hero Section -->
<section class="hero">

    <div class="hero-content">

        <p class="hero-label">THE ART OF EYEWEAR</p>

        <h1>
            See the world<br>
            differently.
        </h1>

        <p class="hero-description">
            Discover eyewear that reflects your individuality.
        </p>

        <a href="#" class="hero-btn">
            Discover the collection
            <span>↗</span>
        </a>

    </div>

    <div class="hero-visual">

    <div class="hero-glow"></div>

    <!-- 3D Glasses -->
    <img
    src="{{ asset('images/jano-glasses.png') }}"
    alt="JANO luxury sunglasses"
    class="hero-product-image"
>

    <div class="hero-orbit"></div>
    <div class="hero-platform"></div>

</div>

</section>


{{-- Section Collections --}}
<section class="collections">

    <div class="collections-header">

        <p class="section-label">EXPLORE JANO</p>

        <h2>Find your <span>perfect vision.</span></h2>

        <p>Discover eyewear designed to express your style.</p>

    </div>

    <div class="collection-grid">

        @foreach ($categories as $category)

            <a href="{{ route('categories.show', $category->id) }}"
               class="collection-card">

                <div class="collection-art">

                    @if ($category->image)

                        <img
                            src="{{ asset('storage/' . $category->image) }}"
                            alt="{{ $category->name }}"
                        >

                    @endif

                </div>

                <div class="collection-info">

                    <div>
                        <h3>{{ $category->name }}</h3>

                        <p>
                            Discover our {{ strtolower($category->name) }} collection.
                        </p>
                    </div>

                    <span class="collection-arrow">↗</span>

                </div>

            </a>

        @endforeach

    </div>

</section>

@endsection
