@extends('layouts.app')

@section('title', 'Privacy Policy')

@section('content')
    <div class="page-head">
        <h1>Privacy Policy</h1>
        <p class="muted">Last updated {{ config('shop.legal.updated') }}</p>
    </div>

    @php($company = config('shop.company'))

    <article class="legal-page">
        <p>
            This policy explains what personal information {{ $company['name'] }} collects, why we need
            it, and what you can ask us to do with it.
        </p>

        <h2>What we collect</h2>
        <ul>
            <li>Your name, email address, phone number and delivery address.</li>
            <li>Order details, including products, quantities, totals and delivery status.</li>
            <li>Account details such as your email address and a securely hashed password.</li>
            <li>Basic technical information such as your IP address and browser, used for security and troubleshooting.</li>
        </ul>

        <h2>Why we use it</h2>
        <ul>
            <li>To process, pack and deliver your orders.</li>
            <li>To contact you about an order, a return or a support request.</li>
            <li>To keep accounts secure and prevent fraud or abuse.</li>
            <li>To meet our legal, tax and accounting obligations.</li>
            <li>To improve the shop and understand which pages and products are used.</li>
        </ul>

        <h2>Who we share it with</h2>
        <p>
            We only share what is needed to run the shop. This may include delivery companies, payment
            providers, hosting and email providers, and professional advisers. We do not sell your
            personal information. We may disclose information if the law requires it.
        </p>

        <h2>Cookies and sessions</h2>
        <p>
            The shop uses essential cookies and session storage to keep your cart, log you in and protect
            forms from cross-site request forgery. These are required for the shop to work. We do not use
            advertising cookies.
        </p>

        <h2>How long we keep it</h2>
        <p>
            We keep order and accounting records for as long as the law requires. Account information is
            kept while your account is open. Other information is deleted or anonymised when it is no
            longer needed.
        </p>

        <h2>Your rights</h2>
        <p>
            Depending on where you live, you may have the right to access, correct, delete or restrict
            the use of your personal information, or to object to certain processing. Contact us to make
            a request. We may need to verify your identity first.
        </p>

        <h2>Security</h2>
        <p>
            We use passwords hashed with a modern algorithm, encrypted connections in production, and
            access controls on our systems. No website can promise perfect security, but we take these
            measures seriously and review them regularly.
        </p>

        <h2>Children</h2>
        <p>
            The shop is not intended for children below the age required to enter a contract in their
            country. We do not knowingly collect their personal information.
        </p>

        <h2>Changes and contact</h2>
        <p>
            We may update this policy from time to time. The date above shows the latest version. For any
            privacy question, email
            <a href="mailto:{{ $company['email'] ?: config('mail.from.address') }}">{{ $company['email'] ?: config('mail.from.address') }}</a>
            or use our <a href="{{ route('contact.show') }}">contact form</a>.
        </p>
    </article>
@endsection
