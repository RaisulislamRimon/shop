<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('q')->toString();
        $categorySlug = $request->string('category')->toString();

        $products = Product::query()
            ->active()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.Str::lower($search).'%';

                $query->where(function ($query) use ($term) {
                    $query->whereRaw('LOWER(name) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(description) LIKE ?', [$term]);
                });
            })
            ->when($categorySlug !== '', function ($query) use ($categorySlug) {
                $query->whereHas('category', fn ($query) => $query->where('slug', $categorySlug));
            })
            ->latest()
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();
        $activeCategory = $categorySlug !== '' ? $categories->firstWhere('slug', $categorySlug) : null;

        return view('shop.products.index', compact('products', 'categories', 'search', 'activeCategory'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        $product->load('category');

        $related = Product::query()
            ->active()
            ->inStock()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->take(4)
            ->get();

        return view('shop.products.show', compact('product', 'related'));
    }
}
