
@extends('layouts.admin')

@section('title', 'Edit Category | JANO')

@section('content')

<section class="category-editor">

    <div class="category-editor-intro">

        <a href="{{ route('admin.categories.index') }}" class="category-back">
            ← Back to categories
        </a>

        <span class="category-eyebrow">JANO / ADMINISTRATION</span>

        <h1>Refine your<br>collection <em>idea.</em></h1>

        

    </div>

    <div class="category-editor-form">

        <div class="category-form-heading">
            <span>EDIT COLLECTION</span>
            <h2>Category details</h2>
        </div>

        <form action="{{ route('admin.categories.update', $category) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="category-input-group">
                <label for="name">Category name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    placeholder="e.g. Sunglasses"
                >
            </div>

            <div class="category-input-group">

                @if ($category->image)
                    <img
                        src="{{ asset('storage/' . $category->image) }}"
                        alt="{{ $category->name }}"
                        style="width: 100%; height: 180px; object-fit: cover; margin-bottom: 15px;"
                    >
                @endif

                <label for="image">Choose a new image (optional)</label>

                <div class="category-upload-area">
                    <div class="category-upload-icon">＋</div>

                    <strong>Choose a new category image</strong>

                    <p>Leave empty to keep the current image</p>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/*"
                    >
                </div>
            </div>

            <div class="category-form-actions">

                <button type="submit">
                    Update category <span>↗</span>
                </button>
            </div>

        </form>

    </div>

</section>

@endsection
