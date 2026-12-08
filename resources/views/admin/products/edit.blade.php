
@extends('layouts.admin')

@section('title', 'Edit Product | JANO')

@section('content')

<section class="admin-product-form">

    <div class="form-header">
        <p>JANO ADMINISTRATION</p>
        <h1>Edit Product</h1>
        <span>Update your product information.</span>
    </div>

    <form action="{{ route('admin.product.update', $product) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Product Name</label>
            <input type="text"
                   name="name"
                   value="{{ old('name', $product->name) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description"
                      rows="4"
                      required>{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Price (TND)</label>
            <input type="number"
                   name="price"
                   step="0.01"
                   min="0"
                   value="{{ old('price', $product->price) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Stock Quantity</label>
            <input type="number"
                   name="stock"
                   min="0"
                   step="1"
                   value="{{ old('stock', $product->stock) }}"
                   placeholder="Enter available quantity"
                   required>
        </div>

        <div class="form-group">
            <label>Category</label>

            <select name="category_id" id="category" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id', $product->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Brand</label>

            <select name="brand_id" id="brand" required>
                <option value="">Select a brand</option>

                @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}"
                            data-category="{{ $brand->category_id }}"
                            @selected(old('brand_id', $product->brand_id) == $brand->id)>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Target</label>

            <select name="target" required>
                <option value="Men" @selected(old('target', $product->target) == 'Men')>Men</option>
                <option value="Women" @selected(old('target', $product->target) == 'Women')>Women</option>
                <option value="Unisex" @selected(old('target', $product->target) == 'Unisex')>Unisex</option>
                <option value="Kids" @selected(old('target', $product->target) == 'Kids')>Kids</option>
            </select>
        </div>

        <button type="submit">Save Changes</button>

    </form>

</section>

<script>
    const categorySelect = document.getElementById('category');
    const brandSelect = document.getElementById('brand');

    const allBrands = Array.from(brandSelect.options).slice(1);

    function filterBrands() {

        const selectedCategory = categorySelect.value;
        const selectedBrand = brandSelect.value;

        brandSelect.innerHTML = '<option value="">Select a brand</option>';

        allBrands.forEach(function(brand) {

            if (brand.dataset.category === selectedCategory) {
                brandSelect.appendChild(brand);
            }

        });

        const brandExists = Array.from(brandSelect.options)
            .some(option => option.value === selectedBrand);

        if (brandExists) {
            brandSelect.value = selectedBrand;
        }
    }

    categorySelect.addEventListener('change', function() {
        filterBrands();
        brandSelect.value = '';
    });

    filterBrands();
</script>

@endsection
