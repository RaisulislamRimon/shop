<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Currency
    |--------------------------------------------------------------------------
    |
    | Symbol used when displaying prices. Change it to your local currency.
    |
    */

    'currency' => env('SHOP_CURRENCY', '$'),

    /*
    |--------------------------------------------------------------------------
    | Company details
    |--------------------------------------------------------------------------
    |
    | Shown on invoices. Fill these in with your own business information.
    |
    */

    'company' => [
        'name' => env('SHOP_COMPANY_NAME', 'Shop'),
        'address' => env('SHOP_COMPANY_ADDRESS', ''),
        'phone' => env('SHOP_COMPANY_PHONE', ''),
        'email' => env('SHOP_COMPANY_EMAIL', ''),
        'tax_id' => env('SHOP_COMPANY_TAX_ID', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Shipping
    |--------------------------------------------------------------------------
    |
    | A single flat shipping fee per order. Set "free_over" to the order
    | subtotal (before tax) at which shipping becomes free, or leave it
    | empty to always charge the flat rate.
    |
    */

    'shipping' => [
        'flat_rate' => (float) env('SHOP_SHIPPING_FLAT_RATE', 0),
        'free_over' => filled(env('SHOP_SHIPPING_FREE_OVER'))
            ? (float) env('SHOP_SHIPPING_FREE_OVER')
            : null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Tax
    |--------------------------------------------------------------------------
    |
    | "rate" is a percentage (for example 15 for 15%). When "included" is
    | true, product prices are treated as tax-inclusive and the tax is only
    | shown for information. Set "apply_to_shipping" to also tax shipping.
    |
    */

    'tax' => [
        'rate' => (float) env('SHOP_TAX_RATE', 0),
        'included' => (bool) env('SHOP_TAX_INCLUDED', false),
        'apply_to_shipping' => (bool) env('SHOP_TAX_APPLY_TO_SHIPPING', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Legal pages
    |--------------------------------------------------------------------------
    |
    | "updated" is shown at the top of the terms, privacy and returns pages.
    | Update it whenever you change the wording. "returns_days" is the number
    | of days customers have to return an item after delivery.
    |
    */

    'legal' => [
        'updated' => env('SHOP_LEGAL_UPDATED', '28 November 2026'),
        'returns_days' => (int) env('SHOP_RETURNS_DAYS', 14),
    ],

];
