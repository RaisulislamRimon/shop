@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
    <div class="page-head">
        <h1>Orders</h1>
        <p class="muted">{{ $orders->total() }} {{ Str::plural('order', $orders->total()) }} found.</p>
    </div>

    <div class="filter-tabs">
        <a href="{{ route('admin.orders.index') }}" @class(['filter-tab', 'active' => $status === ''])>
            All
        </a>
        @foreach (\App\Models\Order::STATUSES as $value => $label)
            <a href="{{ route('admin.orders.index', ['status' => $value]) }}"
               @class(['filter-tab', 'active' => $status === $value])>{{ $label }}</a>
        @endforeach
    </div>

    @if ($orders->isEmpty())
        <div class="empty-state">
            <h2>No orders found</h2>
            <p>Orders placed in the shop will appear here.</p>
        </div>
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
                    @foreach ($orders as $order)
                        <tr>
                            <td><strong>{{ $order->displayNumber() }}</strong></td>
                            <td>
                                {{ $order->customer_name }}
                                <div class="muted small">{{ $order->email }}</div>
                            </td>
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

        {{ $orders->links('partials.pagination') }}
    @endif
@endsection
