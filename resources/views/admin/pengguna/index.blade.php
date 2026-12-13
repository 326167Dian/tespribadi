@extends('layouts.admin')
@section('judul', 'Admin & Petugas')
@section('isi')
<div style="display:flex; justify-content:space-between; gap:12px; flex-wrap:wrap; align-items:center; margin-bottom:14px">
    <form class="filter" method="GET" style="margin:0">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, username, email">
        <select name="peran"><option value="">Semua peran</option>@foreach (\App\Models\User::PERAN as $k => $v)<option value="{{ $k }}" @selected(request('peran') === $k)>{{ $v }}</option>@endforeach</select>
        <button class="tombol tombol-utama tombol-kecil">Filter</button>
    </form>
    <a href="{{ route('admin.pengguna.create') }}" class="tombol tombol-utama tombol-kecil">+ Tambah admin</a>
</div>
<p class="kecil muted"><strong>Pemilik</strong>: akses penuh, termasuk mengelola admin dan menghapus data. <strong>Petugas</strong>: operasional harian; batasannya akan ditambahkan bertahap.</p>
<div class="tabel-gulir">
<table class="tabel">
    <thead><tr><th>Nama</th><th>Username / Email</th><th>Peran</th><th>Status</th><th>Terakhir masuk</th><th></th></tr></thead>
    <tbody>
    @forelse ($admin as $a)
        <tr>
            <td><strong>{{ $a->name }}</strong>@if ($a->is(auth()->user())) <span class="pil">Anda</span>@endif @if ($a->no_hp)<div class="kecil muted">{{ $a->no_hp }}</div>@endif</td>
            <td>{{ $a->username ? '@'.$a->username : '-' }}<div class="kecil muted">{{ $a->email }}</div></td>
            <td><span class="pil {{ $a->peran === 'pemilik' ? '' : 'pil-emas' }}">{{ $a->labelPeran() }}</span></td>
            <td>{!! $a->aktif ? '<span class="pil">Aktif</span>' : '<span class="pil pil-koral">Nonaktif</span>' !!}</td>
            <td class="kecil">{{ $a->terakhir_masuk_at?->translatedFormat('d M Y H:i') ?? 'Belum pernah' }}</td>
            <td style="white-space:nowrap">
                <a href="{{ route('admin.pengguna.edit', $a) }}" class="tombol tombol-garis tombol-kecil">Ubah</a>
                @unless ($a->is(auth()->user()))
                    <form method="POST" action="{{ route('admin.pengguna.destroy', $a) }}" style="display:inline" onsubmit="return confirm('Hapus akun {{ $a->name }}? Tindakan ini tidak bisa dibatalkan.')">
                        @csrf @method('DELETE')
                        <button class="tombol tombol-kecil" style="background:#fbe3dc; color:var(--merah)">Hapus</button>
                    </form>
                @endunless
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="muted">Belum ada admin.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="paginasi">{{ $admin->links() }}</div>
@endsection
