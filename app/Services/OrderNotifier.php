<?php

namespace App\Services;

use App\Mail\AdminNewOrder;
use App\Mail\OrderConfirmation;
use App\Mail\OrderStatusUpdated;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends the transactional emails that go with an order.
 *
 * Failures are logged instead of thrown so a broken mail server never
 * prevents an order from being placed or a status from being changed.
 */
class OrderNotifier
{
    private const NOTIFIABLE_STATUSES = [
        Order::STATUS_SHIPPED,
        Order::STATUS_COMPLETED,
        Order::STATUS_CANCELLED,
    ];

    public function orderPlaced(Order $order): void
    {
        $order->loadMissing('items');

        $this->send(fn () => Mail::to($order->email)->send(new OrderConfirmation($order)));
        $this->send(fn () => Mail::to($this->storeEmail())->send(new AdminNewOrder($order)));
    }

    public function statusChanged(Order $order, string $previousStatus): void
    {
        if ($order->status === $previousStatus) {
            return;
        }

        if (! in_array($order->status, self::NOTIFIABLE_STATUSES, true)) {
            return;
        }

        $order->loadMissing('items');

        $this->send(fn () => Mail::to($order->email)->send(new OrderStatusUpdated($order, $previousStatus)));
    }

    private function storeEmail(): string
    {
        return (string) (config('shop.company.email') ?: config('mail.from.address'));
    }

    private function send(callable $callback): void
    {
        try {
            $callback();
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
