@extends('layouts.app')

@section('judul', 'Buat Akun')

@push('kepala')<meta name="robots" content="noindex">@endpush

@section('isi')
<section class="seksi">
    <div class="wadah-sempit" style="max-width:560px">
        <div class="kartu">
            <div class="tengah">
                <div style="font-size:2.6rem">✅</div>
                <span class="label-seksi">Pembayaran berhasil</span>
                <h2>Satu langkah lagi, {{ $sesi->namaDepan() }}</h2>
                <p class="muted">Buat akun supaya laporan <strong>{{ $sesi->modul->nama }}</strong> tersimpan dan bisa kamu buka lagi kapan saja, dari perangkat mana pun.</p>
            </div>
            @include('partials.pesan')
            <form method="POST" action="{{ route('akun.simpan', $sesi) }}" novalidate>
                @csrf
                <div class="isian">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" maxlength="30" required autocomplete="username" placeholder="mis. aisyah_27">
                    <div class="kecil muted">Huruf, angka, strip, atau garis bawah. Tanpa spasi.</div>
                </div>
                <div class="isian">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $sesi->email) }}" maxlength="150" required autocomplete="email">
                    <div class="kecil muted">Dipakai untuk masuk dan mengatur ulang password bila lupa.</div>
                </div>
                <div class="isian">
                    <label for="no_hp">Nomor HP / WhatsApp</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" maxlength="20" required inputmode="tel" autocomplete="tel" placeholder="081234567890">
                </div>
                <div class="grid grid-2" style="gap:12px">
                    <div class="isian">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required autocomplete="new-password" minlength="8">
                    </div>
                    <div class="isian">
                        <label for="password_confirmation">Ulangi password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" minlength="8">
                    </div>
                </div>
                <div class="kecil muted" style="margin:-6px 0 16px">Minimal 8 karakter.</div>
                <button class="tombol tombol-utama tombol-blok">Buat akun & buka laporan →</button>
            </form>
            <p class="tengah kecil" style="margin-top:16px">Sudah punya akun? <a href="{{ route('akun.masuk') }}">Masuk di sini</a>. Laporan ini otomatis tersimpan ke akunmu setelah masuk.</p>
        </div>
    </div>
</section>
@endsection
