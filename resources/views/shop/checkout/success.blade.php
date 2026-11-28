@extends('layouts.app')

@section('title', 'Order placed')

@section('content')
    <div class="page-head">
        <h1>Thank you for your order!</h1>
        <p class="muted">
            Order {{ $order->displayNumber() }} was placed on {{ $order->created_at->format('d M Y, H:i') }}.
            We will contact you on {{ $order->phone }} to confirm delivery.
        </p>
    </div>

    <div class="cart-layout">
        <div class="stack">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ config('shop.currency') }}{{ number_format((float) $item->unit_price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="text-right">{{ config('shop.currency') }}{{ number_format((float) $item->line_total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="form-card">
                <h2>Delivery address</h2>
                <p class="muted">
                    {{ $order->customer_name }}<br>
                    {{ $order->address }}<br>
                    @if ($order->city) {{ $order->city }}<br> @endif
                    {{ $order->phone }}<br>
                    {{ $order->email }}
                </p>
            </div>
        </div>

        <aside class="summary">
            <h3>Order summary</h3>

            <div class="summary-row">
                <span>Order number</span>
                <span>{{ $order->displayNumber() }}</span>
            </div>
            <div class="summary-row">
                <span>Status</span>
                <span>@include('partials.status-badge', ['status' => $order->status])</span>
            </div>
            <div class="summary-row">
                <span>Payment</span>
                <span>Cash on delivery</span>
            </div>

            @include('partials.totals', ['summary' => $order->summary()])

            <a class="button button-primary button-block" href="{{ route('account.orders.show', $order) }}">View order</a>
            <a class="button button-block mt-1" href="{{ route('orders.invoice', $order) }}">Download invoice</a>
            <a class="button button-block mt-1" href="{{ route('products.index') }}">Continue shopping</a>
        </aside>
    </div>
@endsection
