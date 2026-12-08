
@extends('layouts.admin')

@section('title', 'Orders | JANO Admin')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <div>
            <span class="admin-subtitle">JANO ADMINISTRATION</span>
            <h1>Orders</h1>
            <p>Manage customer orders in one place.</p>
        </div>
    </div>

    <div class="admin-table-container">

        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Products</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($orders as $order)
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
                            {{ $order->created_at->format('d M Y') }}
                        </td>

                        <td>
                            {{ number_format($order->total, 2) }} DT
                        </td>

                        <td>
                            <span class="order-status status-{{ $order->status }}">
                                 {{ ucfirst($order->status) }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}"
                               class="admin-view-btn">
                                View Details
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="admin-empty">
                            No orders found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</section>

@endsection
