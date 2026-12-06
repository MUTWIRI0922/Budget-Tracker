<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/sass/app.scss','resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>@yield('title')</title>
    <style>

    </style>
</head>

<body>
    @yield('content')

    <nav class="mobile-nav" aria-label="Mobile navigation">
        <a class="active" href="{{ route('dashboard') }}" aria-label="Overview"><i class="bi bi-house-door"></i></a>
        <a href="{{ route('expenses') }}" aria-label="Expenses"><i class="bi bi-currency-dollar"></i></a>
        <a href="{{ route('budgets') }}" aria-label="Budgets"><i class="bi bi-wallet"></i></a>
        <a href="{{ route('profile') }}" aria-label="Profile"><i class="bi bi-person"></i></a>
    </nav>
</body>

</html>