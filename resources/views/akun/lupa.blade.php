@extends('layouts.app')

@section('judul', 'Lupa Password')

@section('isi')
<section class="seksi">
    <div class="wadah-sempit" style="max-width:460px">
        <form method="POST" action="{{ route('password.email') }}" class="kartu">
            @csrf
            <h2>Lupa password</h2>
            <p class="muted kecil">Masukkan email akunmu. Kami akan mengirim tautan untuk membuat password baru.</p>
            @include('partials.pesan')
            <div class="isian"><label for="email">Email</label><input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus></div>
            <button class="tombol tombol-utama tombol-blok">Kirim tautan</button>
            <p class="tengah kecil" style="margin-top:16px"><a href="{{ route('akun.masuk') }}">← Kembali ke halaman masuk</a></p>
        </form>
    </div>
</section>
@endsection
