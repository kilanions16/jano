@extends('layouts.admin')

@section('title', 'Create Category | JANO')

@section('content')

<section class="category-editor">

    <div class="category-editor-intro">

        <a href="{{ route('admin.categories.index') }}" class="category-back">
            ← Back to categories
        </a>

        <span class="category-eyebrow">JANO / ADMINISTRATION</span>

        <h1>Every collection<br>starts with an <em>idea.</em></h1>

    
      

    </div>

    <div class="category-editor-form">

        <div class="category-form-heading">
            <span>NEW COLLECTION</span>
            <h2>Category details</h2>
            <p>Fill in the information below.</p>
        </div>

<form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
            <div class="category-input-group">
                <label for="name">Category name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="e.g. Sunglasses"
                >
            </div>

            <div class="category-input-group">
                <label for="image">Category image</label>

                <div class="category-upload-area">
                    <div class="category-upload-icon">＋</div>

                    <strong>Choose your category image</strong>

                    <p>Upload an image from your computer</p>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/*"
                    >
                </div>
            </div>

            <div class="category-form-actions">
                <span>Make it simple. Make it memorable.</span>

                <button type="submit">
                    Save category <span>↗</span>
                </button>
            </div>

        </form>

    </div>

</section>

@endsection