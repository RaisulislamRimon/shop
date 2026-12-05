@extends('layouts.app')

@section('title', 'Create account')

@section('content')
    <div class="auth-wrap">
        <div class="auth-card">
            <h1>Create your account</h1>
            <p class="muted">It only takes a minute and makes checkout easier.</p>

            <p class="hint">We will email you a verification link after you sign up.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="field">
                    <label for="name">Full name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
                </div>

                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required>
                    <p class="hint">At least 8 characters.</p>
                </div>

                <div class="field">
                    <label for="password_confirmation">Confirm password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required>
                </div>

                <button type="submit" class="button button-primary button-block">Create account</button>
            </form>

            <p class="hint">
                By creating an account you agree to our
                <a href="{{ route('legal.terms') }}">terms</a> and
                <a href="{{ route('legal.privacy') }}">privacy policy</a>.
            </p>

            <p class="auth-alt">
                Already registered? <a href="{{ route('login') }}">Log in</a>
            </p>
        </div>
    </div>
@endsection
