
@extends('layouts.admin')

@section('title', 'Add Product | JANO')

@section('content')

<section class="admin-product-form">

    <div class="form-header">
        <p>JANO ADMINISTRATION</p>
        <h1>Add New Product</h1>
        <span>Add a new piece to your collection.</span>
    </div>

    <form action="{{ route('admin.product.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="form-group">
            <label>Product Name</label>
            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   placeholder="Enter product name"
                   required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description"
                      rows="4"
                      placeholder="Product description"
                      required>{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label>Price (TND)</label>
            <input type="number"
                   name="price"
                   step="0.01"
                   min="0"
                   value="{{ old('price') }}"
                   placeholder="Enter price"
                   required>
        </div>

        <div class="form-group">
            <label>Stock Quantity</label>
            <input type="number"
                   name="stock"
                   min="0"
                   step="1"
                   value="{{ old('stock', 0) }}"
                   placeholder="Enter available quantity"
                   required>
        </div>

        <div class="form-group">
            <label>Category</label>

            <select name="category_id" id="category" required>
                <option value="">Select a category</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id') == $category->id)>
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
                            @selected(old('brand_id') == $brand->id)>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Target</label>

            <select name="target" required>
                <option value="">Select target</option>
                <option value="Men" @selected(old('target') == 'Men')>Men</option>
                <option value="Women" @selected(old('target') == 'Women')>Women</option>
                <option value="Unisex" @selected(old('target') == 'Unisex')>Unisex</option>
                <option value="Kids" @selected(old('target') == 'Kids')>Kids</option>
            </select>
        </div>

        <div class="form-group">
            <label>Product Image</label>
            <input type="file" name="image" accept="image/*">
        </div>

        <button type="submit">Add Product</button>

    </form>

</section>

<script>
    const categorySelect = document.getElementById('category');
    const brandSelect = document.getElementById('brand');

    const allBrands = Array.from(brandSelect.options).slice(1);

    function filterBrands() {

        const selectedCategory = categorySelect.value;
        const previousBrand = brandSelect.value;

        brandSelect.innerHTML = '<option value="">Select a brand</option>';

        allBrands.forEach(function(brand) {

            if (brand.dataset.category === selectedCategory) {
                brandSelect.appendChild(brand);
            }

        });

        const brandExists = Array.from(brandSelect.options)
            .some(option => option.value === previousBrand);

        if (brandExists) {
            brandSelect.value = previousBrand;
        }
    }

    categorySelect.addEventListener('change', filterBrands);

    filterBrands();
</script>

@endsection
