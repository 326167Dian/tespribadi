@extends('layouts.app')

@section('judul', 'Masuk')

@section('isi')
<section class="seksi">
    <div class="wadah-sempit" style="max-width:460px">
        <form method="POST" action="{{ route('akun.masuk.proses') }}" class="kartu">
            @csrf
            <div class="tengah" style="margin-bottom:12px">
                <span class="label-seksi">Akun {{ config('app.name') }}</span>
                <h2>Masuk</h2>
                <p class="muted kecil">Lihat kembali semua hasil tes dan laporan lengkapmu.</p>
            </div>
            @include('partials.pesan')
            <div class="isian"><label for="login">Username atau email</label><input type="text" id="login" name="login" value="{{ old('login') }}" required autofocus autocomplete="username"></div>
            <div class="isian"><label for="password">Password</label><input type="password" id="password" name="password" required autocomplete="current-password"></div>
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; gap:10px">
                <label class="centang"><input type="checkbox" name="ingat" value="1" checked> Ingat saya</label>
                <a href="{{ route('password.request') }}" class="kecil">Lupa password?</a>
            </div>
            <button class="tombol tombol-utama tombol-blok">Masuk</button>
            <p class="tengah kecil muted" style="margin-top:16px">Belum punya akun? Akun dibuat setelah kamu membeli laporan lengkap.</p>
        </form>
    </div>
</section>
@endsection
