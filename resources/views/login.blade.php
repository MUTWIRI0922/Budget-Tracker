@extends('layouts.app')
@section('title', 'Log in - Bajeta')
@section('content')
<main class="auth-page row p-3">
    <section class="auth-panel col-12 " aria-label="Log in">
        <a class="auth-brand" href="/">
            <span class="brand-mark" aria-hidden="true">
                <img src="{{asset('images/Bajeta full identity.svg')}}" alt="" srcset="">

            </span>
        </a>

        <div class="auth-card">
            <div class="auth-heading">
                <span class="auth-kicker">Welcome back</span>
                <h1>Log in to your account</h1>
                <p>Pick up where you left off and keep your budget moving.</p>
            </div>

            @if ($errors->any())
            <div class="alert alert-danger auth-alert" role="alert">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label" for="email">Email address</label>
                    <input id="email" name="email" type="email" class="form-control auth-input @error('email') is-invalid @enderror"
                        value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" required autofocus>
                    @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label class="form-label" for="password">Password</label>
                        <a class="auth-link small" href="#">Forgot password?</a>
                    </div>
                    <input id="password" name="password" type="password" class="form-control auth-input @error('password') is-invalid @enderror"
                        placeholder="Enter your password" autocomplete="current-password" required>
                    @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                    <label class="form-check-label" for="remember">Keep me logged in</label>
                </div>

                <button type="submit" class="btn btn-success auth-submit">Log in</button>
            </form>

            <p class="auth-switch">New to Bajeta? <a class="auth-link" href="{{ route('register') }}">Create an account</a></p>
        </div>
    </section>

    <aside class="auth-aside col-12 " aria-label="Bajeta benefits">
        <div class="auth-aside-inner">
            <span class="aside-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                    <path d="M4 19V9m5 10V5m6 14v-7m5 7V3" />
                </svg>
            </span>
            <h2>Your money, clearly organized.</h2>
            <p>Track spending, set goals, and understand exactly where every shilling goes.</p>
            <div class="aside-stats">
                <div><strong>12k+</strong><span>active users</span></div>
                <div><strong>72%</strong><span>average monthly plan</span></div>
            </div>
        </div>
    </aside>
</main>
@endsection