
@extends('layouts.app')

@section('title', $category->name . ' | JANO')

@section('content')

<section class="products-section">

    <div class="products-header">

        <p class="products-eyebrow">THE JANO COLLECTION</p>

        <h1>{{ $category->name }}</h1>

        <span class="products-count" id="products-count">
            {{ $products->count() }} PRODUCTS
        </span>

        <div class="products-filters">

            <div class="filter-group">
                <label for="target-filter">Target</label>

                <select id="target-filter">
                    <option value="all">All Targets</option>
                    <option value="Women">Women</option>
                    <option value="Men">Men</option>
                    <option value="Kids">Kids</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="brand-filter">Brand</label>

                <select id="brand-filter">
                    <option value="all">All Brands</option>

                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}">
                            {{ $brand->name }}
                        </option>
                    @endforeach

                </select>
            </div>

        </div>

    </div>

    <div class="products-grid" id="products-grid">

        @forelse ($products as $product)

            <div class="product-card"
                 data-brand="{{ $product->brand_id }}"
                 data-target="{{ $product->target }}">

                <a href="{{ route('products.show', $product->id) }}"
                   class="product-card-link">

                    <div class="product-image">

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

                        <span class="product-tag">
                            {{ $product->target }}
                        </span>

                    </div>

                    <div class="product-info">

                        <p class="product-brand">
                            {{ $product->brand->name ?? $product->brand }}
                        </p>

                        <h3>{{ $product->name }}</h3>

                        <div class="product-bottom">

                            <span class="product-price">
                                {{ $product->price }} TND
                            </span>

                            <span class="product-arrow">↗</span>

                        </div>

                    </div>

                </a>

                @if (auth()->check() && auth()->user()->role !== 'admin')

                    <form action="{{ route('cart.add', $product->id) }}"
                          method="POST"
                          class="product-cart-form">

                        @csrf

                        <button type="submit" class="product-add-btn">
                            Add to Bag
                        </button>

                    </form>

                @elseif (!auth()->check())

                    <a href="{{ route('login') }}"
                       class="product-add-btn">
                        Login to Add to Bag
                    </a>

                @endif

            </div>

        @empty

            <div class="products-empty">
                <h2>Coming Soon</h2>
                <p>New pieces are coming to this collection.</p>
            </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    <div class="products-pagination">
        {{ $products->links() }}
    </div>

    <div class="products-empty" id="no-products" style="display: none;">

        <h2>No Products Found</h2>

        <p>There are no products for this brand yet.</p>

    </div>

</section>

<script>

    const targetFilter = document.getElementById('target-filter');
    const brandFilter = document.getElementById('brand-filter');

    const productCards = document.querySelectorAll('.product-card');
    const productsCount = document.getElementById('products-count');
    const noProducts = document.getElementById('no-products');

    // Keep the original list of brands
    const allBrands = Array.from(brandFilter.options).slice(1);


    // Filter products by Target and Brand
    function filterProducts() {

        const selectedTarget = targetFilter.value;
        const selectedBrand = brandFilter.value;

        let visibleCount = 0;

        productCards.forEach(function(card) {

            const productTarget = card.dataset.target;

            const matchesTarget =
                selectedTarget === 'all' ||
                productTarget === selectedTarget ||
                (
                    (selectedTarget === 'Men' || selectedTarget === 'Women') &&
                    productTarget === 'Unisex'
                );

            const matchesBrand =
                selectedBrand === 'all' ||
                card.dataset.brand === selectedBrand;

            if (matchesTarget && matchesBrand) {

                card.style.display = '';

                visibleCount++;

            } else {

                card.style.display = 'none';

            }

        });

        // Update products count
        productsCount.textContent = visibleCount + ' PRODUCTS';

        // Display empty message
        noProducts.style.display =
            visibleCount === 0 ? 'block' : 'none';

    }


    // Filter available brands according to Target
    function filterBrands() {

        const selectedTarget = targetFilter.value;
        const currentBrand = brandFilter.value;

        brandFilter.innerHTML =
            '<option value="all">All Brands</option>';

        const availableBrands = new Set();

        productCards.forEach(function(card) {

            const productTarget = card.dataset.target;

            const matchesTarget =
                selectedTarget === 'all' ||
                productTarget === selectedTarget ||
                (
                    (selectedTarget === 'Men' || selectedTarget === 'Women') &&
                    productTarget === 'Unisex'
                );

            if (matchesTarget) {
                availableBrands.add(card.dataset.brand);
            }

        });

        // Add only available brands
        allBrands.forEach(function(brand) {

            if (availableBrands.has(brand.value)) {
                brandFilter.appendChild(brand.cloneNode(true));
            }

        });

        // Keep selected brand if still available
        brandFilter.value =
            currentBrand === 'all' || availableBrands.has(currentBrand)
                ? currentBrand
                : 'all';

        filterProducts();

    }


    // Events
    targetFilter.addEventListener('change', filterBrands);

    brandFilter.addEventListener('change', filterProducts);


    // Initial display
    filterBrands();

</script>

@endsection
