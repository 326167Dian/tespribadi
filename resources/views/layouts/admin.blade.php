<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('judul', 'Admin') · {{ config('app.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=2">
</head>
<body>
<div class="admin-badan">
    <aside class="admin-samping">
        <a href="{{ route('admin.dashboard') }}" class="logo"><span class="logo-tanda">☾</span>{{ config('app.name') }}</a>
        <a class="menu {{ request()->routeIs('admin.dashboard') ? 'aktif' : '' }}" href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
        <a class="menu {{ request()->routeIs('admin.hasil') ? 'aktif' : '' }}" href="{{ route('admin.hasil') }}">📝 Hasil Tes</a>
        <a class="menu {{ request()->routeIs('admin.order') ? 'aktif' : '' }}" href="{{ route('admin.order') }}">💳 Order</a>
        <a class="menu {{ request()->routeIs('admin.modul') ? 'aktif' : '' }}" href="{{ route('admin.modul') }}">⚙️ Modul & Harga</a>
        <a class="menu {{ request()->routeIs('admin.pembayaran') ? 'aktif' : '' }}" href="{{ route('admin.pembayaran') }}">💰 Pembayaran</a>
        @can('pemilik')
            <a class="menu {{ request()->routeIs('admin.pengguna.*') ? 'aktif' : '' }}" href="{{ route('admin.pengguna.index') }}">👥 Admin &amp; Petugas</a>
        @endcan
        <a class="menu" href="{{ route('beranda') }}" target="_blank">🌐 Lihat situs</a>
        <div class="kecil" style="margin:22px 14px 0; opacity:.85">Masuk sebagai<br><strong>{{ auth()->user()->name }}</strong> · {{ auth()->user()->labelPeran() }}</div>
        <form method="POST" action="{{ route('admin.logout') }}" style="margin:12px 14px 0">@csrf<button class="tombol tombol-garis tombol-kecil" style="color:#fff; border-color:rgba(255,255,255,.4)">Keluar</button></form>
    </aside>
    <main class="admin-isi">
        <h1 style="font-size:1.6rem">@yield('judul')</h1>
        @include('partials.pesan')
        @yield('isi')
    </main>
</div>
</body>
</html>
