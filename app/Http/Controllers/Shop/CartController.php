<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Cart;
use App\Services\OrderCalculator;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Cart $cart, OrderCalculator $calculator)
    {
        return view('shop.cart.index', [
            'items' => $cart->contents(),
            'summary' => $calculator->summarize($cart->subtotal()),
        ]);
    }

    public function add(Request $request, Product $product, Cart $cart)
    {
        abort_unless($product->is_active, 404);

        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        if ($product->stock < 1) {
            return back()->with('status', 'Sorry, "'.$product->name.'" is out of stock.');
        }

        $cart->add($product, (int) ($data['quantity'] ?? 1));

        return back()->with('status', '"'.$product->name.'" was added to your cart.');
    }

    public function update(Request $request, Product $product, Cart $cart)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $cart->update($product, (int) $data['quantity']);

        return redirect()->route('cart.index')->with('status', 'Your cart has been updated.');
    }

    public function remove(Product $product, Cart $cart)
    {
        $cart->remove($product);

        return redirect()->route('cart.index')->with('status', '"'.$product->name.'" was removed from your cart.');
    }

    public function clear(Cart $cart)
    {
        $cart->clear();

        return redirect()->route('cart.index')->with('status', 'Your cart is now empty.');
    }
}
