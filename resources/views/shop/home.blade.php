@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="hero">
        <div class="hero-content">
            <span class="eyebrow">New season &middot; New finds</span>
            <h1>Everyday essentials, delivered to your door.</h1>
            <p>Browse the catalogue, add what you like to the cart and check out in a minute. Simple, fast and secure.</p>
            <div class="hero-actions">
                <a class="button button-primary" href="{{ route('products.index') }}">Shop all products</a>
                @guest
                    <a class="button button-ghost" href="{{ route('register') }}">Create an account</a>
                @endguest
            </div>
        </div>
    </section>

    @if ($categories->isNotEmpty())
        <section class="section">
            <div class="section-head">
                <h2>Shop by category</h2>
            </div>

            <div class="category-grid">
                @foreach ($categories as $category)
                    <a class="category-chip" href="{{ route('products.index', ['category' => $category->slug]) }}">
                        <strong>{{ $category->name }}</strong>
                        <span>{{ $category->products_count }} {{ Str::plural('product', $category->products_count) }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="section">
        <div class="section-head">
            <h2>Latest arrivals</h2>
            <a class="link-more" href="{{ route('products.index') }}">View all &rarr;</a>
        </div>

        @if ($products->isEmpty())
            <div class="empty-state">
                <h2>No products yet</h2>
                <p>Add a few products from the admin panel and they will show up here.</p>
            </div>
        @else
            <div class="product-grid">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @endif
    </section>
@endsection
