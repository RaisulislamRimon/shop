@extends('layouts.app')

@section('title', 'My orders')

@section('content')
    <div class="page-head">
        <h1>My orders</h1>
        <p class="muted">Track the orders you have placed with us.</p>
    </div>

    @if ($orders->isEmpty())
        <div class="empty-state">
            <h2>No orders yet</h2>
            <p>When you place an order it will appear here.</p>
            <a class="button button-primary mt-1" href="{{ route('products.index') }}">Start shopping</a>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td><strong>{{ $order->displayNumber() }}</strong></td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>{{ $order->items_count }}</td>
                            <td>{{ config('shop.currency') }}{{ number_format((float) $order->total, 2) }}</td>
                            <td>@include('partials.status-badge', ['status' => $order->status])</td>
                            <td class="text-right">
                                <a class="button button-small" href="{{ route('account.orders.show', $order) }}">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $orders->links('partials.pagination') }}
    @endif
@endsection
