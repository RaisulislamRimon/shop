@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="page-head">
        <h1>Dashboard</h1>
        <p class="muted">A quick overview of your shop.</p>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-label">Products</div>
            <div class="stat-value">{{ $stats['products'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Categories</div>
            <div class="stat-value">{{ $stats['categories'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Orders</div>
            <div class="stat-value">{{ $stats['orders'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Revenue</div>
            <div class="stat-value">{{ config('shop.currency') }}{{ number_format($stats['revenue'], 2) }}</div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h2>Recent orders</h2>
            <a class="link-more" href="{{ route('admin.orders.index') }}">All orders</a>
        </div>

        @if ($recentOrders->isEmpty())
            <p class="muted">No orders yet.</p>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Placed</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentOrders as $order)
                            <tr>
                                <td><strong>{{ $order->displayNumber() }}</strong></td>
                                <td>{{ $order->customer_name }}</td>
                                <td>{{ $order->items_count }}</td>
                                <td>{{ config('shop.currency') }}{{ number_format((float) $order->total, 2) }}</td>
                                <td>@include('partials.status-badge', ['status' => $order->status])</td>
                                <td>{{ $order->created_at->format('d M Y') }}</td>
                                <td class="text-right">
                                    <a class="button button-small" href="{{ route('admin.orders.show', $order) }}">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="panel">
        <div class="panel-head">
            <h2>Low stock</h2>
            <a class="link-more" href="{{ route('admin.products.index') }}">All products</a>
        </div>

        @if ($lowStock->isEmpty())
            <p class="muted">All products are well stocked.</p>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Stock</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lowStock as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td><span class="badge-out">{{ $product->stock }} left</span></td>
                                <td class="text-right">
                                    <a class="button button-small" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
