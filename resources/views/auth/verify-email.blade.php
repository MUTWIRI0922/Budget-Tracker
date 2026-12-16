@extends('layouts.app')
@section('title', 'Verify email - Bajeta')
@section('content')
<main class="auth-page">
    <section class="auth-panel" aria-label="Verify email">
        <a class="auth-brand" href="/">
            <span class="brand-mark" aria-hidden="true">
                <img src="{{ asset('images/Bajeta full identity.svg') }}" alt="">
            </span>
        </a>

        <div class="auth-card verification-card">
            @if (session('success'))
                <div class="alert alert-success auth-alert success-alert" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('resent'))
                <div class="alert alert-success auth-alert success-alert" role="alert">
                    A new verification link has been sent to your email address.
                </div>
            @endif

            <span class="verification-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                    <path d="M3 5h18v14H3zM3 6l9 7 9-7"/>
                </svg>
            </span>

            <div class="auth-heading verification-heading">
                <span class="auth-kicker">One last step</span>
                <h1>Verify your email address</h1>
                <p>We sent a verification link to <strong>{{ auth()->user()->email }}</strong>. Open the link in that email to activate your account.</p>
            </div>

            <div class="verification-note">
                <strong>Did not receive it?</strong>
                <span>Check your spam folder or request another link.</span>
            </div>

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-success auth-submit">Resend verification email</button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="verification-switch">
                @csrf
                <button type="submit" class="auth-link">Log out</button>
            </form>
        </div>
    </section>

    <aside class="auth-aside" aria-label="Bajeta account security">
        <div class="auth-aside-inner">
            <span class="aside-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                    <path d="M12 3 5 6v5c0 4.8 2.9 8.2 7 10 4.1-1.8 7-5.2 7-10V6l-7-3Zm-3 9 2 2 4-4"/>
                </svg>
            </span>
            <h2>A safe start for your money.</h2>
            <p>Verifying your email helps protect your account and keeps your budget information secure.</p>
        </div>
    </aside>
</main>
@endsection