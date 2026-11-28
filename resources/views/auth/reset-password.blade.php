@extends('layouts.app')

@section('title', 'Choose a new password')

@section('content')
    <div class="auth-wrap">
        <div class="auth-card">
            <h1>Choose a new password</h1>
            <p class="muted">Pick a strong password you have not used before.</p>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required autofocus>
                </div>

                <div class="field">
                    <label for="password">New password</label>
                    <input id="password" type="password" name="password" required>
                    <p class="hint">At least 8 characters.</p>
                </div>

                <div class="field">
                    <label for="password_confirmation">Confirm new password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required>
                </div>

                <button type="submit" class="button button-primary button-block">Reset password</button>
            </form>
        </div>
    </div>
@endsection
