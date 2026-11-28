@extends('layouts.app')

@section('title', 'Verify your email')

@section('content')
    <div class="auth-wrap">
        <div class="auth-card">
            <h1>Verify your email</h1>
            <p class="muted">
                We sent a verification link to <strong>{{ auth()->user()->email }}</strong>.
                Open it to finish setting up your account.
            </p>

            <div class="alert alert-success">
                You can keep browsing the shop, but you will need to verify your email before checking out.
            </div>

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="button button-primary button-block">Resend verification email</button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="button button-block">Log out</button>
            </form>
        </div>
    </div>
@endsection
