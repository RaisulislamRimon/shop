@extends('layouts.admin')

@section('title', 'Products')

@section('content')
    <div class="page-head">
        <div class="row-between">
            <div>
                <h1>Products</h1>
                <p class="muted">{{ $products->total() }} {{ Str::plural('product', $products->total()) }} in the catalogue.</p>
            </div>
            <a class="button button-primary" href="{{ route('admin.products.create') }}">New product</a>
        </div>
    </div>

    @if ($products->isEmpty())
        <div class="empty-state">
            <h2>No products yet</h2>
            <p>Create your first product to start selling.</p>
            <a class="button button-primary mt-1" href="{{ route('admin.products.create') }}">New product</a>
        </div>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Visible</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>
                                @if ($product->imageUrl())
                                    <img class="thumb" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                                @else
                                    <span class="thumb-placeholder">{{ Str::upper(Str::substr($product->name, 0, 1)) }}</span>
                                @endif
                            </td>
                            <td><strong>{{ $product->name }}</strong></td>
                            <td>{{ $product->category?->name ?? 'Uncategorised' }}</td>
                            <td>{{ config('shop.currency') }}{{ number_format((float) $product->price, 2) }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                @if ($product->is_active)
                                    <span class="badge-stock">Yes</span>
                                @else
                                    <span class="badge-out">No</span>
                                @endif
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a class="button button-small" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                          onsubmit="return confirm('Delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button button-small button-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $products->links('partials.pagination') }}
    @endif
@endsection
