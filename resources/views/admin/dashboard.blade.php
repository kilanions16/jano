
@extends('layouts.admin')

@section('title', 'Admin Dashboard | JANO')

@section('content')

<div class="admin-dashboard">

    <div class="dashboard-header">
        <div>
            <p class="dashboard-eyebrow">JANO ADMINISTRATION</p>
            <h1>Welcome back, {{ auth()->user()->name }}</h1>
        </div>

        <a href="{{ route('home') }}" class="dashboard-store-link">
            View Store ↗
        </a>
    </div>

    <div class="dashboard-stats">

        <div class="dashboard-stat-card">
            <p>Total Products</p>
            <h2>{{ $productsCount }}</h2>
            <span>Products in your store</span>
        </div>

        <div class="dashboard-stat-card">
            <p>Total Categories</p>
            <h2>{{ $categoriesCount }}</h2>
            <span>Available categories</span>
        </div>

        <div class="dashboard-stat-card">
            <p>Total Brands</p>
            <h2>{{ $brandsCount }}</h2>
            <span>Brands in your collection</span>
        </div>

        <div class="dashboard-stat-card">
            <p>Customer Messages</p>
            <h2>{{ $messagesCount }}</h2>
            <span>Messages received</span>
        </div>

        <div class="dashboard-stat-card">
            <p>Total Orders</p>
            <h2>{{ $ordersCount }}</h2>
            <span>Customer orders received</span>
        </div>

    </div>

    {{-- RECENT PRODUCTS --}}

    <div class="dashboard-section">

        <div class="dashboard-section-header">
            <div>
                <p>YOUR COLLECTION</p>
                <h2>Recent Products</h2>
            </div>

            <a href="{{ route('admin.product.index') }}">View All ↗</a>
        </div>

        <div class="dashboard-table-container">
            <table class="dashboard-table">

                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Brand</th>
                        <th>Price</th>
                        <th>Target</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentProducts as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->brand?->name ?? '—' }}</td>
                            <td>{{ number_format($product->price, 2) }}</td>
                            <td>{{ $product->target }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">No products available yet.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    {{-- RECENT MESSAGES --}}

    <div class="dashboard-section">

        <div class="dashboard-section-header">
            <div>
                <p>CLIENT RELATIONS</p>
                <h2>Recent Messages</h2>
            </div>

            <a href="{{ route('admin.messages.index') }}">View All ↗</a>
        </div>

        <div class="dashboard-table-container">
            <table class="dashboard-table">

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentMessages as $message)
                        <tr>
                            <td>{{ $message->name }}</td>
                            <td>{{ $message->email }}</td>
                            <td>{{ $message->subject }}</td>
                            <td>{{ $message->created_at->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">No messages received yet.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    {{-- RECENT ORDERS --}}

    <div class="dashboard-section">

        <div class="dashboard-section-header">
            <div>
                <p>JANO SALES</p>
                <h2>Recent Orders</h2>
            </div>

            <a href="{{ route('admin.orders.index') }}">View All ↗</a>
        </div>

        <div class="dashboard-table-container">
            <table class="dashboard-table">

                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Products</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>

                            <td>#{{ $order->id }}</td>

                            <td>
                                {{ $order->user->name ?? $order->full_name }}
                            </td>

                            <td>
                                <div class="admin-order-products-preview">

                                    @foreach ($order->items as $item)
                                        @if ($item->product && $item->product->image)
                                            <img
                                                src="{{ asset('storage/' . $item->product->image) }}"
                                                alt="{{ $item->product->name }}"
                                                title="{{ $item->product->name }}"
                                                class="admin-order-product-image"
                                            >
                                        @endif
                                    @endforeach

                                </div>
                            </td>

                            <td>
                                {{ $order->created_at->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ number_format($order->total, 2) }} DT
                            </td>

                            <td>
                                <span class="order-status status-{{ $order->status }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6">No orders received yet.</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection
