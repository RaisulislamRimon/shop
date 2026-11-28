@extends('layouts.app')

@section('title', 'Order '.$order->displayNumber())

@section('content')
    <div class="page-head">
        <div class="row-between">
            <div>
                <h1>Order {{ $order->displayNumber() }}</h1>
                <p class="muted">Placed on {{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
            @include('partials.status-badge', ['status' => $order->status])
        </div>
    </div>

    <div class="two-col">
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

        <aside class="form-card">
            <h2>Delivery details</h2>
            <p class="muted">
                {{ $order->customer_name }}<br>
                {{ $order->address }}<br>
                @if ($order->city) {{ $order->city }}<br> @endif
                {{ $order->phone }}<br>
                {{ $order->email }}
            </p>

            @if ($order->notes)
                <h3>Notes</h3>
                <p class="muted">{{ $order->notes }}</p>
            @endif

            @include('partials.totals', ['summary' => $order->summary()])

            <a class="button button-block mt-2" href="{{ route('orders.invoice', $order) }}">Download invoice</a>
            <a class="button button-block mt-1" href="{{ route('account.orders.index') }}">Back to my orders</a>
        </aside>
    </div>
@endsection
