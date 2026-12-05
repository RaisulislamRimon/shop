@php
    $currency = config('shop.currency');
    $summary = $order->summary();
    $company = config('shop.company');
@endphp

<x-mail::message>
# Thanks for your order, {{ $order->customer_name }}

We have received order **{{ $order->displayNumber() }}** and will contact you shortly to confirm delivery.

@foreach ($order->items as $item)
- {{ $item->quantity }} × {{ $item->product_name }} — {{ $currency }}{{ number_format((float) $item->line_total, 2) }}
@endforeach

**Subtotal:** {{ $currency }}{{ number_format($summary['subtotal'], 2) }}  
**Shipping:** {{ $summary['shipping'] > 0 ? $currency.number_format($summary['shipping'], 2) : 'Free' }}  
@if ($summary['tax_rate'] > 0 || $summary['tax'] > 0)
**Tax{{ $summary['tax_rate'] > 0 ? ' ('.rtrim(rtrim(number_format($summary['tax_rate'], 2, '.', ''), '0'), '.').'%)' : '' }}:** {{ $currency }}{{ number_format($summary['tax'], 2) }}@if ($summary['tax_included']) (included)@endif  
@endif
**Total:** {{ $currency }}{{ number_format($summary['total'], 2) }}

<x-mail::panel>
**Delivery address**  
{{ $order->customer_name }}  
{{ $order->address }}  
@if ($order->city){{ $order->city }}  
@endif
{{ $order->phone }}  
{{ $order->email }}
</x-mail::panel>

Payment method: cash on delivery. Your PDF invoice is attached to this email.

<x-mail::button :url="route('account.orders.show', $order)">
View your order
</x-mail::button>

Thanks,<br>
{{ $company['name'] }}
</x-mail::message>
