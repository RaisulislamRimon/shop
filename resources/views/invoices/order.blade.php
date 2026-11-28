<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->displayNumber() }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 32px;
            color: #1a2233;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 12px;
            line-height: 1.5;
        }
        h1 { margin: 0 0 4px; font-size: 26px; color: #12306b; }
        h2 { margin: 0 0 8px; font-size: 13px; text-transform: uppercase; letter-spacing: 0.08em; color: #6b7a99; }
        p { margin: 0 0 4px; }
        table { width: 100%; border-collapse: collapse; }
        .muted { color: #6b7a99; }
        .header-table td { vertical-align: top; }
        .header-right { text-align: right; }
        .company-name { font-size: 16px; font-weight: bold; color: #12306b; margin-bottom: 4px; }
        .meta { margin-top: 28px; }
        .meta td { width: 50%; vertical-align: top; padding-right: 24px; }
        .items { margin-top: 28px; }
        .items th {
            padding: 8px 10px;
            background: #12306b;
            color: #fff;
            font-size: 10px;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .items td { padding: 9px 10px; border-bottom: 1px solid #e3e8f0; }
        .items .right { text-align: right; }
        .totals { width: 280px; margin-left: auto; margin-top: 18px; }
        .totals td { padding: 5px 10px; }
        .totals .right { text-align: right; }
        .totals .grand td {
            padding-top: 10px;
            border-top: 2px solid #12306b;
            font-size: 15px;
            font-weight: bold;
            color: #12306b;
        }
        .note { margin-top: 28px; color: #6b7a99; font-size: 10px; }
        .footer { margin-top: 36px; padding-top: 12px; border-top: 1px solid #e3e8f0; color: #6b7a99; font-size: 10px; }
    </style>
</head>
<body>
    @php
        $company = config('shop.company');
        $currency = config('shop.currency');
        $summary = $order->summary();
        $rate = (float) $summary['tax_rate'];
        $rateLabel = rtrim(rtrim(number_format($rate, 2, '.', ''), '0'), '.');
    @endphp

    <table class="header-table">
        <tr>
            <td>
                <h1>Invoice</h1>
                <p class="muted">Invoice {{ $order->displayNumber() }}</p>
            </td>
            <td class="header-right">
                <div class="company-name">{{ $company['name'] }}</div>
                @if ($company['address'])
                    <p class="muted">{{ $company['address'] }}</p>
                @endif
                @if ($company['phone'])
                    <p class="muted">{{ $company['phone'] }}</p>
                @endif
                @if ($company['email'])
                    <p class="muted">{{ $company['email'] }}</p>
                @endif
                @if ($company['tax_id'])
                    <p class="muted">Tax ID: {{ $company['tax_id'] }}</p>
                @endif
            </td>
        </tr>
    </table>

    <table class="meta">
        <tr>
            <td>
                <h2>Billed to</h2>
                <p><strong>{{ $order->customer_name }}</strong></p>
                <p>{{ $order->address }}</p>
                @if ($order->city)
                    <p>{{ $order->city }}</p>
                @endif
                <p>{{ $order->phone }}</p>
                <p>{{ $order->email }}</p>
            </td>
            <td>
                <h2>Order details</h2>
                <p><strong>Order:</strong> {{ $order->displayNumber() }}</p>
                <p><strong>Placed:</strong> {{ $order->created_at->format('d M Y, H:i') }}</p>
                <p><strong>Status:</strong> {{ $order->statusLabel() }}</p>
                <p><strong>Payment:</strong> Cash on delivery</p>
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Product</th>
                <th class="right">Unit price</th>
                <th class="right">Qty</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td class="right">{{ $currency }}{{ number_format((float) $item->unit_price, 2) }}</td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">{{ $currency }}{{ number_format((float) $item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td>Subtotal</td>
            <td class="right">{{ $currency }}{{ number_format($summary['subtotal'], 2) }}</td>
        </tr>
        <tr>
            <td>Shipping</td>
            <td class="right">
                @if ($summary['shipping'] > 0)
                    {{ $currency }}{{ number_format($summary['shipping'], 2) }}
                @else
                    Free
                @endif
            </td>
        </tr>
        @if ($rate > 0 || $summary['tax'] > 0)
            <tr>
                <td>
                    Tax @if ($rate > 0)({{ $rateLabel }}%)@endif
                    @if ($summary['tax_included'])
                        <span class="muted">included</span>
                    @endif
                </td>
                <td class="right">{{ $currency }}{{ number_format($summary['tax'], 2) }}</td>
            </tr>
        @endif
        <tr class="grand">
            <td>Total</td>
            <td class="right">{{ $currency }}{{ number_format($summary['total'], 2) }}</td>
        </tr>
    </table>

    @if ($summary['tax_included'])
        <p class="note">Product prices include tax. The tax amount shown above is for information only.</p>
    @endif

    <div class="footer">
        Thank you for shopping with {{ $company['name'] }}. Please keep this invoice for your records.
    </div>
</body>
</html>
