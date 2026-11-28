@extends('layouts.admin')

@section('title', 'Order #'.$order->id)

@section('content')
    <div class="page-head">
        <div class="row-between">
            <div>
                <h1>Order #{{ $order->id }}</h1>
                <p class="muted">Placed on {{ $order->created_at->format('d M Y, H:i') }}</p>
            </div>
            @include('partials.status-badge', ['status' => $order->status])
        </div>
    </div>

    <div class="two-col">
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
                                <td>
                                    {{ $item->product_name }}
                                    @if (! $item->product)
                                        <div class="muted small">Product was deleted from the catalogue</div>
                                    @endif
                                </td>
                                <td>{{ config('shop.currency') }}{{ number_format((float) $item->unit_price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="text-right">{{ config('shop.currency') }}{{ number_format((float) $item->line_total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="form-card">
                <h2>Update status</h2>

                <form method="POST" action="{{ route('admin.orders.update-status', $order) }}">
                    @csrf
                    @method('PATCH')

                    <div class="form-grid">
                        <div class="field">
                            <label for="status">Order status</label>
                            <select id="status" name="status">
                                @foreach (\App\Models\Order::STATUSES as $value => $label)
                                    <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="button button-primary">Save status</button>
                </form>
            </div>
        </div>

        <aside class="stack">
            <div class="form-card">
                <h2>Customer</h2>
                <p class="muted">
                    {{ $order->customer_name }}<br>
                    {{ $order->email }}<br>
                    {{ $order->phone }}
                </p>

                <h3>Delivery address</h3>
                <p class="muted">
                    {{ $order->address }}<br>
                    @if ($order->city) {{ $order->city }}<br> @endif
                </p>

                @if ($order->notes)
                    <h3>Notes</h3>
                    <p class="muted">{{ $order->notes }}</p>
                @endif
            </div>

            <div class="form-card">
                <h2>Summary</h2>

                <div class="summary-row">
                    <span>Items</span>
                    <span>{{ $order->items->sum('quantity') }}</span>
                </div>
                <div class="summary-row">
                    <span>Payment</span>
                    <span>Cash on delivery</span>
                </div>
                <div class="summary-row summary-total">
                    <span>Total</span>
                    <span>{{ config('shop.currency') }}{{ number_format((float) $order->total, 2) }}</span>
                </div>

                <a class="button button-block mt-2" href="{{ route('admin.orders.index') }}">Back to orders</a>
            </div>
        </aside>
    </div>
@endsection
