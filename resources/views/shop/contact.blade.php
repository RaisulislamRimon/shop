@extends('layouts.app')

@section('title', 'Contact us')

@section('content')
    @php($company = config('shop.company'))
    @php($contactEmail = $company['email'] ?: config('mail.from.address'))

    <div class="page-head">
        <h1>Contact us</h1>
        <p class="muted">Questions about an order, a product or a return? Send us a message.</p>
    </div>

    <div class="two-col">
        <div class="form-card">
            <h2>Send a message</h2>

            <form method="POST" action="{{ route('contact.send') }}">
                @csrf

                <div class="honeypot" aria-hidden="true">
                    <label for="website">Website</label>
                    <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="form-grid">
                    <div class="field">
                        <label for="name">Your name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" required>
                    </div>

                    <div class="field">
                        <label for="email">Email address</label>
                        <input id="email" type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required>
                    </div>
                </div>

                <div class="field">
                    <label for="subject">Subject</label>
                    <input id="subject" type="text" name="subject" value="{{ old('subject') }}" required>
                </div>

                <div class="field">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="7" required>{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="button button-primary">Send message</button>
            </form>
        </div>

        <aside class="form-card">
            <h2>Store details</h2>

            <p class="muted">
                <strong>{{ $company['name'] }}</strong>
                @if ($company['address'])
                    <br>{{ $company['address'] }}
                @endif
                @if ($company['phone'])
                    <br><a href="tel:{{ $company['phone'] }}">{{ $company['phone'] }}</a>
                @endif
                <br><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
            </p>

            <h3>Response time</h3>
            <p class="muted">We usually reply within one business day.</p>

            <h3>Order questions</h3>
            <p class="muted">
                Include your order number so we can find it faster. You can find it in
                @auth
                    <a href="{{ route('account.orders.index') }}">your orders</a>.
                @else
                    your order confirmation email.
                @endauth
            </p>

            <h3>Policies</h3>
            <p class="muted">
                Read our <a href="{{ route('legal.terms') }}">terms</a>,
                <a href="{{ route('legal.privacy') }}">privacy policy</a> and
                <a href="{{ route('legal.returns') }}">returns policy</a>.
            </p>
        </aside>
    </div>
@endsection
