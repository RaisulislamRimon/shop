@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <nav class="breadcrumb">
        <a href="{{ route('home') }}">Home</a> /
        <a href="{{ route('products.index') }}">Shop</a>
        @if ($product->category)
            / <a href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>
        @endif
        / {{ $product->name }}
    </nav>

    <div class="two-col">
        <div class="detail-media">
            @if ($product->imageUrl())
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
            @else
                <span class="placeholder-media">{{ Str::upper(Str::substr($product->name, 0, 1)) }}</span>
            @endif
        </div>

        <div class="detail-body">
            @if ($product->category)
                <span class="product-category">{{ $product->category->name }}</span>
            @endif

            <h1>{{ $product->name }}</h1>

            <p class="price-large">{{ config('shop.currency') }}{{ number_format((float) $product->price, 2) }}</p>

            <p class="stock-line">
                @if ($product->stock > 0)
                    In stock &middot; {{ $product->stock }} available
                @else
                    <span class="badge-out">Sold out</span>
                @endif
            </p>

            <p>{!! nl2br(e($product->description)) !!}</p>

            @if ($product->stock > 0)
                <form method="POST" action="{{ route('cart.add', $product) }}" class="qty-form mt-2">
                    @csrf
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" aria-label="Quantity">
                    <button type="submit" class="button button-primary">Add to cart</button>
                </form>
            @else
                <p class="muted mt-2">This product is currently unavailable. Please check back later.</p>
            @endif

            <p class="hint mt-2">Cash on delivery. You can review everything in your cart before placing the order.</p>

            <p class="mt-3">
                <a href="{{ route('products.index') }}">&larr; Continue shopping</a>
            </p>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <h2>Related products</h2>
            </div>

            <div class="product-grid">
                @foreach ($related as $relatedProduct)
                    @include('partials.product-card', ['product' => $relatedProduct])
                @endforeach
            </div>
        </section>
    @endif
@endsection
