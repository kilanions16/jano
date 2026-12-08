
@extends('layouts.admin')

@section('title', 'Brand Management | JANO')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <div>
            <span class="admin-subtitle">JANO ADMINISTRATION</span>
            <h1>Brand Management</h1>
            <p>Manage your brands and their categories.</p>
        </div>

        <a href="{{ route('admin.brands.create') }}" class="admin-add-btn">
            + Add Brand
        </a>
    </div>

    <div class="admin-table-container">

        <div class="admin-table-header">
            <h2>All Brands</h2>
            <span>{{ $brands->total() }} brands</span>
        </div>

        <table class="admin-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Brand Name</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($brands as $brand)

                    <tr>
                        <td>#{{ $brand->id }}</td>

                        <td>{{ $brand->name }}</td>

                        <td>{{ $brand->category->name }}</td>

                        <td>
                            <a href="{{ route('admin.brands.edit', $brand) }}"
                               class="admin-action">
                                Edit
                            </a>

                            <form action="{{ route('admin.brands.destroy', $brand) }}"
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

                @empty

                    <tr>
                        <td colspan="4">No brands found.</td>
                    </tr>

                @endforelse
            </tbody>

        </table>

    </div>

    {{-- Pagination --}}
    <div class="products-pagination">
        {{ $brands->links() }}
    </div>

</section>

@endsection
