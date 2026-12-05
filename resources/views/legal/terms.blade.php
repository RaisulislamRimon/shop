@extends('layouts.app')

@section('title', 'Terms of Service')

@section('content')
    <div class="page-head">
        <h1>Terms of Service</h1>
        <p class="muted">Last updated {{ config('shop.legal.updated') }}</p>
    </div>

    @php($company = config('shop.company'))

    <article class="legal-page">
        <p>
            These terms apply to every order placed with {{ $company['name'] }} through this website.
            By placing an order you agree to them, so please read them before you check out.
        </p>

        <h2>Orders and acceptance</h2>
        <p>
            An order is an offer to buy. We accept it when we confirm it by email or phone. We may refuse
            or cancel an order if a product is out of stock, if the price was listed incorrectly, or if
            we suspect fraud. If we cancel an order you have already paid for, we will refund you in full.
        </p>

        <h2>Prices and payment</h2>
        <p>
            Prices are shown in {{ config('shop.currency') }} and include any tax stated at checkout.
            Shipping is added separately and shown before you place the order. The current payment method
            is cash on delivery unless we agree otherwise in writing.
        </p>

        <h2>Delivery</h2>
        <p>
            Delivery times are estimates, not guarantees. Please give us a complete and accurate address
            and phone number. Risk passes to you when the order is delivered. If delivery fails because
            the address or contact details are wrong, you may be responsible for the return shipping cost.
        </p>

        <h2>Returns and refunds</h2>
        <p>
            Returns are handled under our <a href="{{ route('legal.returns') }}">Returns &amp; Refunds</a>
            policy, which forms part of these terms.
        </p>

        <h2>Your account</h2>
        <p>
            You are responsible for keeping your password private and for activity on your account.
            Give us accurate information and tell us promptly if you think someone else has accessed it.
        </p>

        <h2>Acceptable use</h2>
        <p>
            Do not use this website to break the law, interfere with its operation, attempt to access
            other customers' data, or copy its content for commercial use without permission.
        </p>

        <h2>Liability</h2>
        <p>
            We do not exclude liability that cannot be excluded by law. Otherwise, we are not responsible
            for indirect or consequential losses, and our total liability for an order is limited to the
            amount you paid for that order.
        </p>

        <h2>Changes to these terms</h2>
        <p>
            We may update these terms from time to time. The version published on this page applies to
            new orders from the date shown above.
        </p>

        <h2>Contact us</h2>
        <p>
            Questions about these terms? Email
            <a href="mailto:{{ $company['email'] ?: config('mail.from.address') }}">{{ $company['email'] ?: config('mail.from.address') }}</a>
            or use our <a href="{{ route('contact.show') }}">contact form</a>.
        </p>
    </article>
@endsection
