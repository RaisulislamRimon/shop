@extends('layouts.app')

@section('title', 'Forgot password')

@section('content')
    <div class="auth-wrap">
        <div class="auth-card">
            <h1>Forgot your password?</h1>
            <p class="muted">
                Enter the email address you registered with and we will send you a secure link to choose a new password.
            </p>

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>

                <button type="submit" class="button button-primary button-block">Email password reset link</button>
            </form>

            <p class="auth-alt">
                Remembered it? <a href="{{ route('login') }}">Back to log in</a>
            </p>
        </div>
    </div>
@endsection
