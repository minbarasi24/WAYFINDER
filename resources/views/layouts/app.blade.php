<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'WAYFINDER — Find Your Direction')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/wayfinder.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark wf-nav">
    <div class="container"><a class="navbar-brand fw-bold" href="{{ route('home') }}">WAYFINDER<span class="brand-dot">.</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNav"><div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
            <a class="nav-link" href="{{ route('opportunities.index') }}">Explore Jobs</a>
            <a class="nav-link" href="{{ route('opportunities.index', ['category'=>'government']) }}">Government Jobs</a>
            @auth
                <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-light btn-sm">Logout</button></form>
            @else
                <a class="nav-link" href="{{ route('login') }}">Login</a><a class="btn btn-wf btn-sm" href="{{ route('register') }}">Join WAYFINDER</a>
            @endauth
        </div></div>
    </div>
</nav>
<main>@if(session('status'))<div class="container mt-3"><div class="alert alert-success">{{ session('status') }}</div></div>@endif @yield('content')</main>
<footer class="wf-footer"><div class="container d-flex flex-column flex-md-row justify-content-between gap-2"><span>© {{ date('Y') }} WAYFINDER</span><span>Discover opportunities. Build your future.</span></div></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
