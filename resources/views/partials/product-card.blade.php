<article class="product-card">
    <a class="product-media" href="{{ route('products.show', $product) }}">
        @if ($product->imageUrl())
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <span class="placeholder-media">{{ Str::upper(Str::substr($product->name, 0, 1)) }}</span>
        @endif
    </a>

    <div class="product-body">
        @if ($product->category)
            <span class="product-category">{{ $product->category->name }}</span>
        @endif

        <h3 class="product-name">
            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
        </h3>

        <div class="row-between">
            <span class="product-price">{{ config('shop.currency') }}{{ number_format((float) $product->price, 2) }}</span>
            @if ($product->stock > 0)
                <span class="badge-stock">In stock</span>
            @else
                <span class="badge-out">Sold out</span>
            @endif
        </div>

        <form method="POST" action="{{ route('cart.add', $product) }}" class="card-form">
            @csrf
            <button type="submit" class="button button-primary button-block" @disabled($product->stock < 1)>
                Add to cart
            </button>
        </form>
    </div>
</article>
