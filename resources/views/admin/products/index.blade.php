
@extends('layouts.admin')

@section('title', 'Manage Products | JANO')

@section('content')

<section class="admin-products">

    <div class="admin-products-header">
        <div>
            <h1>Manage Products</h1>
            <p>Manage your eyewear collection.</p>
        </div>

        <a href="{{ route('admin.product.create') }}" class="admin-add-btn">
            + Add New Product
        </a>
    </div>

    {{-- Search and Filters --}}
    <form action="{{ route('admin.product.index') }}" method="GET" class="admin-product-filters">

        <div class="admin-filter-search">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search by product name..."
            >
        </div>

        <div class="admin-filter-group">
            <select name="category_id">
                <option value="">All Categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(request('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="admin-filter-group">
            <select name="brand_id">
                <option value="">All Brands</option>
                @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}"
                        @selected(request('brand_id') == $brand->id)>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="admin-filter-group">
            <select name="target">
                <option value="">All Targets</option>
                <option value="Men" @selected(request('target') == 'Men')>Men</option>
                <option value="Women" @selected(request('target') == 'Women')>Women</option>
                <option value="Unisex" @selected(request('target') == 'Unisex')>Unisex</option>
                <option value="Kids" @selected(request('target') == 'Kids')>Kids</option>
            </select>
        </div>

        <button type="submit" class="admin-filter-btn">
            Apply Filters
        </button>

        <a href="{{ route('admin.product.index') }}" class="admin-reset-btn">
            Reset
        </a>

    </form>

    <p class="admin-products-count">
        {{ $products->total() }} products found
    </p>

    <div class="admin-products-grid">

        @forelse ($products as $product)

            <div class="admin-product-card">

                @if ($product->image)
                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                        class="admin-product-image"
                    >
                @endif

                <h3>{{ $product->name }}</h3>

                <p>{{ $product->brand }}</p>
                <p>{{ $product->price }} TND</p>
                <p>{{ $product->category->name ?? '' }}</p>
                <p>{{ $product->target }}</p>

                <div class="admin-stock-info">
                    <span>Stock Quantity:</span>
                    <strong>{{ $product->stock }}</strong>

                    @if ($product->stock == 0)
                        <span class="stock-status stock-out">Out of Stock</span>
                    @elseif ($product->stock <= 5)
                        <span class="stock-status stock-low">Low Stock</span>
                    @else
                        <span class="stock-status stock-available">Available</span>
                    @endif
                </div>

                <div class="admin-actions">
                    <a href="{{ route('admin.product.edit', $product) }}" class="admin-action">
                        Edit
                    </a>

                    <form action="{{ route('admin.product.destroy', $product) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="admin-action delete">
                            Delete
                        </button>
                    </form>
                </div>

            </div>

        @empty

            <p>No products found.</p>

        @endforelse

    </div>

    {{-- Pagination --}}
    <div class="products-pagination">
        {{ $products->links() }}
    </div>

</section>

@endsection
