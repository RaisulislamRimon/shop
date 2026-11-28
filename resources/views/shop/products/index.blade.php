@extends('layouts.app')

@section('title', $activeCategory?->name ?? 'Shop')

@section('content')
    <div class="page-head">
        <div class="row-between">
            <div>
                <h1>{{ $activeCategory?->name ?? 'All products' }}</h1>
                <p class="muted">
                    {{ $products->total() }} {{ Str::plural('product', $products->total()) }} found
                </p>
            </div>

            <form method="GET" action="{{ route('products.index') }}" class="search-row">
                @if ($activeCategory)
                    <input type="hidden" name="category" value="{{ $activeCategory->slug }}">
                @endif
                <input class="input" type="search" name="q" value="{{ $search }}" placeholder="Search products...">
                <button class="button" type="submit">Search</button>
            </form>
        </div>
    </div>

    <div class="catalog-layout">
        <aside class="filters">
            <h3>Categories</h3>

            <ul class="filter-list">
                <li>
                    <a href="{{ route('products.index', array_filter(['q' => $search])) }}"
                       @class(['active' => ! $activeCategory])>All products</a>
                </li>
                @foreach ($categories as $category)
                    <li>
                        <a href="{{ route('products.index', array_filter(['category' => $category->slug, 'q' => $search])) }}"
                           @class(['active' => $activeCategory?->id === $category->id])>{{ $category->name }}</a>
                    </li>
                @endforeach
            </ul>

            @if ($search !== '')
                <a class="link-more" href="{{ route('products.index') }}">Clear search</a>
            @endif
        </aside>

        <div>
            @if ($products->isEmpty())
                <div class="empty-state">
                    <h2>Nothing found</h2>
                    <p>Try a different search term or browse another category.</p>
                    <a class="button button-primary mt-1" href="{{ route('products.index') }}">Show all products</a>
                </div>
            @else
                <div class="product-grid">
                    @foreach ($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>

                {{ $products->links('partials.pagination') }}
            @endif
        </div>
    </div>
@endsection
