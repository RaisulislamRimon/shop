<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Home') &middot; {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="{{ route('home') }}">{{ config('app.name') }}<span>.</span></a>

        <nav class="main-nav">
            <a href="{{ route('products.index') }}" @class(['active' => request()->routeIs('products.*')])>Shop</a>
            <a href="{{ route('contact.show') }}" @class(['active' => request()->routeIs('contact.*')])>Contact</a>
            @auth
                <a href="{{ route('account.orders.index') }}" @class(['active' => request()->routeIs('account.orders.*')])>My orders</a>
            @endauth
            @if (auth()->user()?->is_admin)
                <a href="{{ route('admin.dashboard') }}">Admin</a>
            @endif
        </nav>

        <div class="header-actions">
            <a class="cart-link" href="{{ route('cart.index') }}">
                Cart <span class="badge">{{ (int) array_sum((array) session('cart', [])) }}</span>
            </a>

            @auth
                <span class="user-name">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="link-button">Log out</button>
                </form>
            @else
                <a href="{{ route('login') }}">Log in</a>
                <a class="button button-primary button-small" href="{{ route('register') }}">Create account</a>
            @endauth
        </div>
    </div>
</header>

<main class="container">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @auth
        @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail
            && ! auth()->user()->hasVerifiedEmail()
            && ! request()->routeIs('verification.notice'))
            <div class="alert alert-error">
                Your email address is not verified.
                <form method="POST" action="{{ route('verification.send') }}" class="inline-form">
                    @csrf
                    <button type="submit" class="link-button">Send a new verification link</button>
                </form>
            </div>
        @endif
    @endauth

    @yield('content')
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <span>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>

        <nav class="footer-links" aria-label="Legal">
            <a href="{{ route('legal.terms') }}">Terms</a>
            <a href="{{ route('legal.privacy') }}">Privacy</a>
            <a href="{{ route('legal.returns') }}">Returns</a>
            <a href="{{ route('contact.show') }}">Contact</a>
        </nav>

        <span>Built with PHP &amp; Laravel</span>
    </div>
</footer>
</body>
</html>
