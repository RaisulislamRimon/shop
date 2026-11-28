@extends('layouts.app')

@section('title', 'Log in')

@section('content')
    <div class="auth-wrap">
        <div class="auth-card">
            <h1>Welcome back</h1>
            <p class="muted">Log in to check out faster and view your orders.</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required>
                    <p class="hint"><a href="{{ route('password.request') }}">Forgot your password?</a></p>
                </div>

                <div class="field">
                    <label class="checkbox-field">
                        <input type="checkbox" name="remember" value="1">
                        Remember me
                    </label>
                </div>

                <button type="submit" class="button button-primary button-block">Log in</button>
            </form>

            <p class="auth-alt">
                New here? <a href="{{ route('register') }}">Create an account</a>
            </p>
        </div>
    </div>
@endsection
