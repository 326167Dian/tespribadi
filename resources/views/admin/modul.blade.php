@extends('layouts.admin')
@section('judul', 'Modul & Harga')
@section('isi')
<p class="muted">Atur nama, deskripsi, harga laporan lengkap, dan status aktif tiap tes. Harga 0 berarti laporan lengkap gratis.</p>
<div class="grid grid-2">
@foreach ($modul as $m)
    <form method="POST" action="{{ route('admin.modul.update', $m) }}" class="kartu-polos">
        @csrf @method('PUT')
        <div style="display:flex; justify-content:space-between; gap:10px"><h3>{{ $m->nama }}</h3><span class="pil">{{ $m->pertanyaan_count }} soal</span></div>
        <div class="isian"><label>Nama</label><input type="text" name="nama" value="{{ $m->nama }}" required></div>
        <div class="isian"><label>Tagline</label><input type="text" name="tagline" value="{{ $m->tagline }}"></div>
        <div class="isian"><label>Deskripsi</label><textarea name="deskripsi" rows="3">{{ $m->deskripsi }}</textarea></div>
        <div class="grid grid-2" style="gap:12px">
            <div class="isian"><label>Harga laporan (Rp)</label><input type="number" name="harga" min="0" value="{{ $m->harga }}" required></div>
            <div class="isian"><label>Durasi (menit)</label><input type="number" name="durasi_menit" min="1" value="{{ $m->durasi_menit }}" required></div>
        </div>
        <label class="centang" style="margin-bottom:14px"><input type="checkbox" name="aktif" value="1" @checked($m->aktif)> Aktif (tampil di situs)</label>
        <button class="tombol tombol-utama tombol-kecil">Simpan</button>
        <a href="{{ route('admin.modul.pertanyaan.index', $m) }}" class="tombol tombol-garis tombol-kecil" style="margin-left:6px">Kelola soal</a>
        <a href="{{ route('tes.show', $m) }}" target="_blank" class="kecil" style="margin-left:10px">Lihat tes</a>
    </form>
@endforeach
</div>
@endsection
