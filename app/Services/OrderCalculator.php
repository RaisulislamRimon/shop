<?php

namespace App\Services;

/**
 * Turns a cart subtotal into a full order breakdown using the rules in
 * config/shop.php. Shipping and tax are calculated in one place so the
 * cart, checkout page, stored order and invoice always agree.
 */
class OrderCalculator
{
    /**
     * @return array{subtotal: float, shipping: float, tax: float, tax_rate: float, total: float, tax_included: bool}
     */
    public function summarize(float $subtotal): array
    {
        $subtotal = round(max(0, $subtotal), 2);
        $shipping = $this->shippingFor($subtotal);

        $rate = max(0, (float) config('shop.tax.rate', 0));
        $included = (bool) config('shop.tax.included', false);
        $applyToShipping = (bool) config('shop.tax.apply_to_shipping', false);

        $taxable = $subtotal + ($applyToShipping ? $shipping : 0);

        if ($included) {
            // Prices already contain tax, so only report the embedded amount.
            $tax = $taxable - ($taxable / (1 + $rate / 100));
            $total = $subtotal + $shipping;
        } else {
            $tax = $taxable * ($rate / 100);
            $total = $subtotal + $shipping + $tax;
        }

        return [
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'tax' => round($tax, 2),
            'tax_rate' => $rate,
            'total' => round($total, 2),
            'tax_included' => $included,
        ];
    }

    public function shippingFor(float $subtotal): float
    {
        $flat = max(0, (float) config('shop.shipping.flat_rate', 0));

        if ($flat <= 0) {
            return 0.0;
        }

        $freeOver = config('shop.shipping.free_over');

        if ($freeOver !== null && $subtotal >= (float) $freeOver) {
            return 0.0;
        }

        return round($flat, 2);
    }
}
