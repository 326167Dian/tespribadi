<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Tes Kepribadian & Pengembangan Diri') · {{ config('app.name') }}</title>
    <meta name="description" content="@yield('deskripsi', 'Kenali karakter, kekuatan, makna hidup, dan arah pengembangan dirimu sebagai Muslim.')">
    <meta name="theme-color" content="#174b3b">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=2">
    @stack('kepala')
</head>
<body>
    <header class="nav">
        <div class="wadah">
            <a href="{{ route('beranda') }}" class="logo"><span class="logo-tanda">☾</span>{{ config('app.name') }}</a>
            <nav class="nav-tautan">
                <a href="{{ route('beranda') }}#modul" class="sembunyi-hp">Tes</a>
                <a href="{{ route('beranda') }}#tipe" class="sembunyi-hp">16 Tipe</a>
                <a href="{{ route('beranda') }}#faq" class="sembunyi-hp">FAQ</a>
                @if (auth()->check() && ! auth()->user()->is_admin)
                    <a href="{{ route('akun.index') }}">Akun Saya</a>
                @else
                    <a href="{{ route('akun.masuk') }}">Masuk</a>
                @endif
                <a href="{{ route('tes.show', 'kepribadian') }}" class="tombol tombol-utama tombol-kecil">Mulai Tes</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('isi')
    </main>

    <footer class="kaki">
        <div class="wadah">
            <div>
                <strong>{{ config('app.name') }}</strong> · Kenali dirimu, bertumbuh karena Allah.<br>
                <span class="kecil">Hasil tes adalah alat refleksi diri, bukan diagnosis psikologis.</span>
            </div>
            <div>
                <a href="{{ route('privasi') }}">Privasi</a>
                <a href="{{ route('syarat') }}">Syarat & Ketentuan</a>
                <a href="{{ route('beranda') }}#faq">FAQ</a>
            </div>
        </div>
    </footer>
    @stack('skrip')
</body>
</html>
