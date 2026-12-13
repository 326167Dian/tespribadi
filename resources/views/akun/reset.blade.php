@extends('layouts.app')

@section('judul', 'Atur Ulang Password')

@push('kepala')<meta name="robots" content="noindex">@endpush

@section('isi')
<section class="seksi">
    <div class="wadah-sempit" style="max-width:460px">
        <form method="POST" action="{{ route('password.update') }}" class="kartu">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <h2>Buat password baru</h2>
            @include('partials.pesan')
            <div class="isian"><label for="email">Email</label><input type="email" id="email" name="email" value="{{ old('email', $email) }}" required></div>
            <div class="isian"><label for="password">Password baru</label><input type="password" id="password" name="password" required minlength="8" autocomplete="new-password"></div>
            <div class="isian"><label for="password_confirmation">Ulangi password baru</label><input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password"></div>
            <button class="tombol tombol-utama tombol-blok">Simpan password</button>
        </form>
    </div>
</section>
@endsection
