@php
    $currency = config('shop.currency');
    $rate = (float) ($summary['tax_rate'] ?? 0);
    $rateLabel = rtrim(rtrim(number_format($rate, 2, '.', ''), '0'), '.');
@endphp

<div class="summary-row">
    <span>Subtotal</span>
    <span>{{ $currency }}{{ number_format((float) $summary['subtotal'], 2) }}</span>
</div>
<div class="summary-row">
    <span>Shipping</span>
    <span>
        @if ((float) $summary['shipping'] > 0)
            {{ $currency }}{{ number_format((float) $summary['shipping'], 2) }}
        @else
            Free
        @endif
    </span>
</div>
@if ($rate > 0 || (float) $summary['tax'] > 0)
    <div class="summary-row">
        <span>
            Tax @if ($rate > 0)({{ $rateLabel }}%)@endif
            @if (! empty($summary['tax_included']))
                <span class="muted small">included</span>
            @endif
        </span>
        <span>{{ $currency }}{{ number_format((float) $summary['tax'], 2) }}</span>
    </div>
@endif
<div class="summary-row summary-total">
    <span>Total</span>
    <span>{{ $currency }}{{ number_format((float) $summary['total'], 2) }}</span>
</div>
