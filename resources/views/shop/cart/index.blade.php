@extends('layouts.app')

@section('title', 'Your cart')

@section('content')
    <div class="page-head">
        <h1>Your cart</h1>
    </div>

    @if ($items->isEmpty())
        <div class="empty-state">
            <h2>Your cart is empty</h2>
            <p>Browse the shop and add a few products to get started.</p>
            <a class="button button-primary mt-1" href="{{ route('products.index') }}">Browse products</a>
        </div>
    @else
        <div class="cart-layout">
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th class="text-right">Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>
                                    <div class="cart-product">
                                        @if ($item['product']->imageUrl())
                                            <img class="thumb" src="{{ $item['product']->imageUrl() }}" alt="{{ $item['product']->name }}">
                                        @else
                                            <span class="thumb-placeholder">{{ Str::upper(Str::substr($item['product']->name, 0, 1)) }}</span>
                                        @endif

                                        <div>
                                            <a href="{{ route('products.show', $item['product']) }}"><strong>{{ $item['product']->name }}</strong></a>
                                            <div class="muted small">
                                                {{ config('shop.currency') }}{{ number_format((float) $item['product']->price, 2) }} each
                                            </div>
                                            <div class="muted small">{{ $item['product']->stock }} in stock</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('cart.update', $item['product']) }}" class="qty-form">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="0" max="{{ $item['product']->stock }}" aria-label="Quantity">
                                        <button type="submit" class="button button-small">Update</button>
                                    </form>
                                </td>
                                <td class="text-right">
                                    <strong>{{ config('shop.currency') }}{{ number_format($item['line_total'], 2) }}</strong>
                                </td>
                                <td class="text-right">
                                    <form method="POST" action="{{ route('cart.remove', $item['product']) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button button-small button-danger">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <aside class="summary">
                <h3>Order summary</h3>

                <div class="summary-row">
                    <span>Items</span>
                    <span>{{ $items->sum('quantity') }}</span>
                </div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span>Free</span>
                </div>
                <div class="summary-row summary-total">
                    <span>Total</span>
                    <span>{{ config('shop.currency') }}{{ number_format($total, 2) }}</span>
                </div>

                <a class="button button-primary button-block" href="{{ route('checkout.create') }}">Proceed to checkout</a>

                <form method="POST" action="{{ route('cart.clear') }}" class="mt-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="button button-block">Clear cart</button>
                </form>

                @guest
                    <p class="hint">You will be asked to log in or create an account when you check out.</p>
                @endguest
            </aside>
        </div>
    @endif
@endsection
