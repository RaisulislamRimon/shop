@extends('layouts.app')

@section('title', 'Returns & Refunds')

@section('content')
    <div class="page-head">
        <h1>Returns &amp; Refunds</h1>
        <p class="muted">Last updated {{ config('shop.legal.updated') }}</p>
    </div>

    @php($company = config('shop.company'))
    @php($returnsDays = config('shop.legal.returns_days'))

    <article class="legal-page">
        <p>
            We want you to be happy with your purchase. If something is wrong, contact us and we will
            help. This policy explains how returns work at {{ $company['name'] }}.
        </p>

        <h2>{{ $returnsDays }}-day return window</h2>
        <p>
            You may request a return within {{ $returnsDays }} days of receiving your order. Contact us
            before sending anything back so we can confirm the return and give you the correct address.
        </p>

        <h2>Conditions</h2>
        <ul>
            <li>The item should be unused, in the condition you received it, and in its original packaging where possible.</li>
            <li>Keep your order number or receipt as proof of purchase.</li>
            <li>Do not send an item back before we have approved the return.</li>
        </ul>

        <h2>How to start a return</h2>
        <p>
            Email <a href="mailto:{{ $company['email'] ?: config('mail.from.address') }}">{{ $company['email'] ?: config('mail.from.address') }}</a>
            with your order number, the item you want to return and the reason. Photos help if the item
            arrived damaged or incorrect.
        </p>

        <h2>Refunds</h2>
        <p>
            Once we receive and inspect the returned item, we will tell you whether the refund is
            approved. Approved refunds are sent to the original payment method. For cash-on-delivery
            orders we will agree the refund method with you. Please allow several business days for the
            money to appear, depending on your bank or payment provider.
        </p>

        <h2>Damaged or wrong items</h2>
        <p>
            If your order arrives damaged, defective or different from what you ordered, contact us within
            48 hours of delivery with photos. We will arrange a replacement or refund, including any
            relevant delivery charge.
        </p>

        <h2>Return shipping</h2>
        <p>
            Unless the item is faulty or we sent the wrong item, you are responsible for the cost of
            returning it. Original shipping fees are not refunded unless the law requires it.
        </p>

        <h2>Items we cannot accept</h2>
        <p>
            For hygiene and safety reasons we may not be able to accept opened perishable goods, personal
            care items, custom-made products, or items marked as final sale. We will tell you before you
            buy if an item cannot be returned.
        </p>

        <h2>Cancelling an order</h2>
        <p>
            You can cancel before your order is dispatched by contacting us as soon as possible. If it has
            already shipped, please use the return process above.
        </p>

        <h2>Contact</h2>
        <p>
            Questions about a return? Email
            <a href="mailto:{{ $company['email'] ?: config('mail.from.address') }}">{{ $company['email'] ?: config('mail.from.address') }}</a>
            or use our <a href="{{ route('contact.show') }}">contact form</a>.
        </p>
    </article>
@endsection
