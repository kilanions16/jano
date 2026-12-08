
@extends('layouts.admin')

@section('title', 'Add Brand | JANO')

@section('content')

<section class="admin-product-form">

    <div class="form-header">
        <span class="admin-subtitle">JANO ADMINISTRATION</span>
        <h1>Add New Brand</h1>
        <p>Add a brand to one of your store categories.</p>
    </div>

    <form action="{{ route('admin.brands.store') }}"
          method="POST"
          class="category-editor-form">

        @csrf

        <div class="form-group">
            <label for="name">Brand Name</label>

            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name') }}"
                   placeholder="Enter brand name"
                   required>

            @error('name')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="category_id">Category</label>

            <select name="category_id" id="category_id" required>
                <option value="">Select a category</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach

            </select>

            @error('category_id')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.brands.index') }}" class="admin-cancel-btn">
                Cancel
            </a>

            <button type="submit" class="admin-submit-btn">
                Save Brand
            </button>
        </div>

    </form>

</section>

@endsection
