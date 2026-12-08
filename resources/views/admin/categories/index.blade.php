@extends('layouts.admin')

@section('title', 'Category Management | JANO')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <div>
            <span class="admin-subtitle">JANO ADMINISTRATION</span>
            <h1>Category Management</h1>
            <p>Manage your store categories in one place.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}" class="admin-add-btn">
            + Add Category
        </a>
    </div>

    <div class="admin-table-container">

        <div class="admin-table-header">
            <h2>All Categories</h2>
            <span>{{ $categories->count() }} categories</span>
        </div>

        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td>#{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>
                            <a href="{{ route('admin.categories.edit', $category) }}"
                               class="admin-action">
                                Edit
                            </a>

                            <form action="{{ route('admin.categories.destroy', $category) }}"
                                  method="POST"
                                  style="display: inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="admin-action delete">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</section>

@endsection