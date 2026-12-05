@php
    $currency = config('shop.currency');
    $summary = $order->summary();
@endphp

<x-mail::message>
# New order {{ $order->displayNumber() }}

A new order has just been placed in the shop.

**Customer:** {{ $order->customer_name }}  
**Email:** {{ $order->email }}  
**Phone:** {{ $order->phone }}  
**Placed:** {{ $order->created_at->format('d M Y, H:i') }}  
**Payment:** Cash on delivery

@foreach ($order->items as $item)
- {{ $item->quantity }} × {{ $item->product_name }} — {{ $currency }}{{ number_format((float) $item->line_total, 2) }}
@endforeach

**Subtotal:** {{ $currency }}{{ number_format($summary['subtotal'], 2) }}  
**Shipping:** {{ $summary['shipping'] > 0 ? $currency.number_format($summary['shipping'], 2) : 'Free' }}  
@if ($summary['tax_rate'] > 0 || $summary['tax'] > 0)
**Tax:** {{ $currency }}{{ number_format($summary['tax'], 2) }}  
@endif
**Total:** {{ $currency }}{{ number_format($summary['total'], 2) }}

<x-mail::panel>
**Delivery address**  
{{ $order->customer_name }}  
{{ $order->address }}  
@if ($order->city){{ $order->city }}  
@endif
{{ $order->phone }}
</x-mail::panel>

@if ($order->notes)
**Customer notes:** {{ $order->notes }}
@endif

<x-mail::button :url="route('admin.orders.show', $order)">
Open in admin
</x-mail::button>
</x-mail::message>
