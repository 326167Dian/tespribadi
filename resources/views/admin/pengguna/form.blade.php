@extends('layouts.admin')
@section('judul', $pengguna->exists ? 'Ubah Admin: '.$pengguna->name : 'Tambah Admin')
@section('isi')
@php $diriSendiri = $pengguna->exists && $pengguna->is(auth()->user()); @endphp
<form method="POST" action="{{ $pengguna->exists ? route('admin.pengguna.update', $pengguna) : route('admin.pengguna.store') }}" class="kartu-polos" style="max-width:640px">
    @csrf
    @if ($pengguna->exists) @method('PUT') @endif
    <div class="grid grid-2" style="gap:12px">
        <div class="isian"><label for="name">Nama lengkap</label><input type="text" id="name" name="name" value="{{ old('name', $pengguna->name) }}" required maxlength="100"></div>
        <div class="isian"><label for="username">Username</label><input type="text" id="username" name="username" value="{{ old('username', $pengguna->username) }}" required maxlength="30"></div>
        <div class="isian"><label for="email">Email (untuk login)</label><input type="email" id="email" name="email" value="{{ old('email', $pengguna->email) }}" required maxlength="150"></div>
        <div class="isian"><label for="no_hp">Nomor HP (opsional)</label><input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $pengguna->no_hp) }}" maxlength="20"></div>
    </div>

    <div class="isian">
        <label>Peran</label>
        @foreach (\App\Models\User::PERAN as $k => $v)
            <label class="centang" style="margin-bottom:6px; color:var(--teks)">
                <input type="radio" name="peran" value="{{ $k }}" @checked(old('peran', $pengguna->peran) === $k) @disabled($diriSendiri && $k !== 'pemilik')>
                <span><strong>{{ $v }}</strong> — {{ $k === 'pemilik' ? 'akses penuh, termasuk mengelola admin dan menghapus data' : 'operasional harian (hasil tes, order, verifikasi pembayaran)' }}</span>
            </label>
        @endforeach
    </div>
    <label class="centang" style="margin-bottom:16px; color:var(--teks)">
        <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $pengguna->aktif ?? true)) @disabled($diriSendiri)>
        Akun aktif (bisa masuk ke panel admin)
    </label>
    @if ($diriSendiri)
        <input type="hidden" name="aktif" value="1">
        <p class="kecil muted">Peran dan status akun sendiri tidak bisa diubah, supaya tidak terkunci dari panel admin.</p>
    @endif

    <div class="grid grid-2" style="gap:12px">
        <div class="isian"><label for="password">Password {{ $pengguna->exists ? 'baru (kosongkan bila tidak diganti)' : '' }}</label><input type="password" id="password" name="password" autocomplete="new-password" @unless($pengguna->exists) required @endunless></div>
        <div class="isian"><label for="password_confirmation">Ulangi password</label><input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"></div>
    </div>
    <div style="display:flex; gap:10px">
        <button class="tombol tombol-utama tombol-kecil">{{ $pengguna->exists ? 'Simpan perubahan' : 'Buat akun' }}</button>
        <a href="{{ route('admin.pengguna.index') }}" class="tombol tombol-garis tombol-kecil">Batal</a>
    </div>
</form>
@endsection
