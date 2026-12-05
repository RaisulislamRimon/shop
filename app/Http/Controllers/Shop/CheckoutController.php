<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Services\Cart;
use App\Services\OrderCalculator;
use App\Services\OrderNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function create(Cart $cart, OrderCalculator $calculator)
    {
        if ($cart->isEmpty()) {
            return redirect()->route('cart.index')->with('status', 'Your cart is empty.');
        }

        return view('shop.checkout.create', [
            'items' => $cart->contents(),
            'summary' => $calculator->summarize($cart->subtotal()),
        ]);
    }

    public function store(Request $request, Cart $cart, OrderCalculator $calculator, OrderNotifier $notifier)
    {
        $items = $cart->contents();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('status', 'Your cart is empty.');
        }

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
            'city' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $order = DB::transaction(function () use ($items, $data, $request, $calculator) {
            $subtotal = 0;
            $lines = [];

            foreach ($items as $item) {
                $product = Product::query()
                    ->whereKey($item['product']->id)
                    ->lockForUpdate()
                    ->first();

                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'One of the products in your cart is no longer available.',
                    ]);
                }

                if ($item['quantity'] > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => 'Only '.$product->stock.' of "'.$product->name.'" left in stock. Please update your cart.',
                    ]);
                }

                $lineTotal = (float) $product->price * $item['quantity'];
                $subtotal += $lineTotal;

                $lines[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->price,
                    'quantity' => $item['quantity'],
                    'line_total' => $lineTotal,
                ];

                $product->decrement('stock', $item['quantity']);
            }

            $summary = $calculator->summarize($subtotal);

            $order = Order::create([
                'user_id' => $request->user()->id,
                'customer_name' => $data['customer_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'city' => $data['city'] ?? null,
                'notes' => $data['notes'] ?? null,
                'subtotal' => $summary['subtotal'],
                'shipping_total' => $summary['shipping'],
                'tax_total' => $summary['tax'],
                'tax_rate' => $summary['tax_rate'],
                'total' => $summary['total'],
                'status' => Order::STATUS_PENDING,
            ]);

            $order->items()->createMany($lines);

            return $order;
        });

        $cart->clear();

        $notifier->orderPlaced($order);

        return redirect()->route('checkout.success', $order);
    }

    public function success(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load('items');

        return view('shop.checkout.success', compact('order'));
    }
}
