<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->string('status')->toString();

        $orders = Order::query()
            ->withCount('items')
            ->when(array_key_exists($status, Order::STATUSES), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'status'));
    }

    public function show(Order $order)
    {
        $order->load('items', 'user');

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order, OrderNotifier $notifier)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
        ]);

        $previousStatus = $order->status;

        $this->applyStatusChange($order, $data['status']);

        if ($order->status !== $previousStatus) {
            $notifier->statusChanged($order, $previousStatus);
        }

        return back()->with('status', 'Order status updated to '.$order->statusLabel().'.');
    }

    /**
     * Change the status and keep product stock in sync.
     *
     * Cancelling an order puts its items back into stock. Re-opening a
     * cancelled order reserves that stock again, but only when it is still
     * available. Both changes run inside a locked transaction so two admins
     * (or a checkout happening at the same time) cannot corrupt the stock.
     *
     * @throws ValidationException
     */
    private function applyStatusChange(Order $order, string $newStatus): void
    {
        DB::transaction(function () use ($order, $newStatus) {
            $order = Order::query()
                ->whereKey($order->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            // Nothing to do when the status is already the requested one.
            if ($order->status === $newStatus) {
                return;
            }

            $items = $order->items()->get();

            $products = Product::query()
                ->whereIn('id', $items->pluck('product_id')->filter()->unique())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $wasCancelled = $order->status === Order::STATUS_CANCELLED;
            $willBeCancelled = $newStatus === Order::STATUS_CANCELLED;

            // Re-opening a cancelled order: reserve the stock again.
            if ($wasCancelled && ! $willBeCancelled) {
                foreach ($items as $item) {
                    $product = $products->get($item->product_id);

                    if ($product && $product->stock < $item->quantity) {
                        throw ValidationException::withMessages([
                            'status' => 'Cannot re-open this order: only '.$product->stock.' left of "'.$product->name.'" in stock.',
                        ]);
                    }
                }

                foreach ($items as $item) {
                    $products->get($item->product_id)?->decrement('stock', $item->quantity);
                }
            }

            // Cancelling an order: put the ordered items back into stock.
            if (! $wasCancelled && $willBeCancelled) {
                foreach ($items as $item) {
                    $products->get($item->product_id)?->increment('stock', $item->quantity);
                }
            }

            $order->update(['status' => $newStatus]);
        });

        $order->refresh();
    }
}
