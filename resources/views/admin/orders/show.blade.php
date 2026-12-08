
@extends('layouts.admin')

@section('title', 'Order Details | JANO Admin')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <div>
            <span class="admin-subtitle">JANO ADMINISTRATION</span>
            <h1>Order #{{ $order->id }}</h1>
            <p>Complete information about this customer order.</p>
        </div>

        <a href="{{ route('admin.orders.index') }}" class="admin-back-btn">
            Back to Orders
        </a>
    </div>

    @if (session('success'))
        <div class="admin-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="order-details-grid">

        <div class="order-details-card">
            <h2>Customer Information</h2>

            <div class="order-detail-row">
                <span>Full Name</span>
                <strong>{{ $order->full_name }}</strong>
            </div>

            <div class="order-detail-row">
                <span>Email</span>
                <strong>{{ $order->user->email ?? 'N/A' }}</strong>
            </div>

            <div class="order-detail-row">
                <span>Phone</span>
                <strong>{{ $order->phone }}</strong>
            </div>

            <div class="order-detail-row">
                <span>Address</span>
                <strong>{{ $order->address }}</strong>
            </div>

            <div class="order-detail-row">
                <span>City</span>
                <strong>{{ $order->city }}</strong>
            </div>
        </div>

        <div class="order-details-card">
            <h2>Update Order Status</h2>

            <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                @csrf

                <div class="checkout-field">
                    <label for="status">Order Status</label>

                    <select name="status" id="status" required>
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>
                            Confirmed
                        </option>

                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>
                            Shipped
                        </option>

                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>
                            Delivered
                        </option>
                    </select>

                    @error('status')
                        <p class="checkout-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="checkout-submit-btn">
                    Update Status
                </button>
            </form>
        </div>

        <div class="order-details-card">
            <h2>Order Information</h2>

            <div class="order-detail-row">
                <span>Order ID</span>
                <strong>#{{ $order->id }}</strong>
            </div>

            <div class="order-detail-row">
                <span>Date</span>
                <strong>{{ $order->created_at->format('d M Y') }}</strong>
            </div>

            <div class="order-detail-row">
                <span>Total</span>
                <strong>{{ number_format($order->total, 2) }} DT</strong>
            </div>

            <div class="order-detail-row">
                <span>Current Status</span>
                <strong>{{ ucfirst($order->status) }}</strong>
            </div>
        </div>

    </div>

    <div class="order-details-card order-products-card">

        <h2>Ordered Products</h2>

        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>
                                @if ($item->product && $item->product->image)
                                    <img
                                        src="{{ asset('storage/' . $item->product->image) }}"
                                        alt="{{ $item->product->name }}"
                                        class="admin-order-product-image"
                                    >
                                @else
                                    <span>No image</span>
                                @endif
                            </td>

                            <td>
                                {{ $item->product->name ?? 'Product unavailable' }}
                            </td>

                            <td>{{ number_format($item->price, 2) }} DT</td>

                            <td>{{ $item->quantity }}</td>

                            <td>
                                {{ number_format($item->price * $item->quantity, 2) }} DT
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

</section>

@endsection
