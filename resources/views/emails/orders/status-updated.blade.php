@php($company = config('shop.company'))

<x-mail::message>
# Order {{ $order->displayNumber() }}: {{ $order->statusLabel() }}

Hi {{ $order->customer_name }},

@if ($order->status === \App\Models\Order::STATUS_SHIPPED)
Good news — your order is on its way. Please make sure someone is available to receive it at the delivery address.
@elseif ($order->status === \App\Models\Order::STATUS_COMPLETED)
Your order has been marked as completed. We hope you are happy with it.
@elseif ($order->status === \App\Models\Order::STATUS_CANCELLED)
Your order has been cancelled. If you did not expect this, please contact us and we will look into it.
@endif

<x-mail::button :url="route('account.orders.show', $order)">
View your order
</x-mail::button>

Questions? Reply to this email or use our contact form: {{ route('contact.show') }}

Thanks,<br>
{{ $company['name'] }}
</x-mail::message>
