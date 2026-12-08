
@extends('layouts.admin')

@section('title', 'Edit Brand | JANO')

@section('content')

<section class="admin-product-form">

    <div class="form-header">
        <span class="admin-subtitle">JANO ADMINISTRATION</span>
        <h1>Edit Brand</h1>
        <p>Update your brand information.</p>
    </div>

    <form action="{{ route('admin.brands.update', $brand) }}"
          method="POST"
          class="category-editor-form">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Brand Name</label>

            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name', $brand->name) }}"
                   required>

            @error('name')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="category_id">Category</label>

            <select name="category_id" id="category_id" required>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $brand->category_id) == $category->id ? 'selected' : '' }}>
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
                Update Brand
            </button>
        </div>

    </form>

</section>

@endsection
