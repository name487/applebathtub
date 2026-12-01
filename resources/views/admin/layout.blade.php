<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Dashboard') · Admin · {{ config('shop.site.brand') }}</title>
    <link rel="icon" href="{{ asset('images/brand/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="shell">
    <aside class="side" id="side">
        <a class="brand" href="{{ route('admin.dashboard') }}"><img src="{{ asset('images/brand/logo.png') }}" alt="">Admin Panel</a>
        <nav>
            <a href="{{ route('admin.dashboard') }}" @class(['on' => request()->routeIs('admin.dashboard')])>Dashboard</a>
            <a href="{{ route('admin.orders.index') }}" @class(['on' => request()->routeIs('admin.orders.*')])>Orders @if ($adminCounts['toShip'])<span class="count" title="To ship">{{ $adminCounts['toShip'] }}</span>@endif</a>
            <a href="{{ route('admin.refunds.index') }}" @class(['on' => request()->routeIs('admin.refunds.*')])>Refunds @if ($adminCounts['refunds'])<span class="count">{{ $adminCounts['refunds'] }}</span>@endif</a>
            <a href="{{ route('admin.products.index') }}" @class(['on' => request()->routeIs('admin.products.*')])>Products</a>
            <a href="{{ route('admin.categories.index') }}" @class(['on' => request()->routeIs('admin.categories.*')])>Categories</a>
            <a href="{{ route('admin.banners.index') }}" @class(['on' => request()->routeIs('admin.banners.*')])>Home banners</a>
            <a href="{{ route('admin.pages.index') }}" @class(['on' => request()->routeIs('admin.pages.*')])>Pages</a>
            <a href="{{ route('admin.customers.index') }}" @class(['on' => request()->routeIs('admin.customers.*')])>Customers</a>
            <a href="{{ route('admin.enquiries.index') }}" @class(['on' => request()->routeIs('admin.enquiries.*')])>Enquiries @if ($adminCounts['enquiries'])<span class="count">{{ $adminCounts['enquiries'] }}</span>@endif</a>
            <a href="{{ route('admin.settings.edit') }}" @class(['on' => request()->routeIs('admin.settings.*')])>Settings</a>
        </nav>
        <div class="bottom">
            <nav><a href="{{ route('home') }}" target="_blank">View website ↗</a></nav>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Log out ({{ auth()->user()->name }})</button></form>
        </div>
    </aside>
    <main class="main">
        <div class="top">
            <div class="actions"><button class="btn light menu-btn" type="button" onclick="document.getElementById('side').classList.toggle('open')">☰</button><h1>@yield('title', 'Dashboard')</h1></div>
            <div class="actions">@yield('actions')</div>
        </div>
        @if (session('status'))
            <div class="alert ok" role="status">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="alert bad" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert bad" role="alert">Please fix the following:<ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        @yield('content')
    </main>
</div>
<script>
document.addEventListener('submit', function (e) {
    var message = e.target.getAttribute('data-confirm');
    if (message && !confirm(message)) e.preventDefault();
});
document.addEventListener('click', function (e) {
    var side = document.getElementById('side');
    if (side.classList.contains('open') && !side.contains(e.target) && !e.target.closest('.menu-btn')) side.classList.remove('open');
});
</script>
</body>
</html>
