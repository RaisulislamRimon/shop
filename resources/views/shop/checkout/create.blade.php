@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <div class="page-head">
        <h1>Checkout</h1>
        <p class="muted">Enter your delivery details and we will take care of the rest.</p>
    </div>

    <div class="cart-layout">
        <form method="POST" action="{{ route('checkout.store') }}" class="form-card">
            @csrf

            <h2>Delivery details</h2>

            <div class="form-grid">
                <div class="field">
                    <label for="customer_name">Full name</label>
                    <input id="customer_name" type="text" name="customer_name"
                           value="{{ old('customer_name', auth()->user()->name) }}" required>
                </div>

                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" type="email" name="email"
                           value="{{ old('email', auth()->user()->email) }}" required>
                </div>

                <div class="field">
                    <label for="phone">Phone number</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" required>
                </div>

                <div class="field">
                    <label for="city">City</label>
                    <input id="city" type="text" name="city" value="{{ old('city') }}">
                </div>
            </div>

            <div class="field">
                <label for="address">Delivery address</label>
                <textarea id="address" name="address" required>{{ old('address') }}</textarea>
            </div>

            <div class="field">
                <label for="notes">Order notes <span class="muted small">(optional)</span></label>
                <textarea id="notes" name="notes" placeholder="Landmark, preferred delivery time...">{{ old('notes') }}</textarea>
            </div>

            <p class="hint">Payment method: cash on delivery.</p>

            <div class="form-actions">
                <button type="submit" class="button button-primary">Place order</button>
                <a class="button" href="{{ route('cart.index') }}">Back to cart</a>
            </div>
        </form>

        <aside class="summary">
            <h3>Your order</h3>

            @foreach ($items as $item)
                <div class="summary-row">
                    <span>{{ $item['product']->name }} &times; {{ $item['quantity'] }}</span>
                    <span>{{ config('shop.currency') }}{{ number_format($item['line_total'], 2) }}</span>
                </div>
            @endforeach

            <div class="summary-row">
                <span>Shipping</span>
                <span>Free</span>
            </div>

            <div class="summary-row summary-total">
                <span>Total</span>
                <span>{{ config('shop.currency') }}{{ number_format($total, 2) }}</span>
            </div>
        </aside>
    </div>
@endsection
