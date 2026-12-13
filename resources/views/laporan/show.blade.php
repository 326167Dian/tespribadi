@extends('layouts.app')

@section('judul', 'Laporan '.$sesi->modul->nama.' · '.$sesi->namaDepan())

@push('kepala')<meta name="robots" content="noindex">@endpush

@section('isi')
<div class="wadah-sempit" style="padding:28px 0 60px">
    @include('partials.pesan')
    <div class="aksi-laporan" style="margin-bottom:18px">
        <a href="{{ route('hasil.show', $sesi) }}" class="tombol tombol-garis tombol-kecil">← Hasil singkat</a>
        <button type="button" onclick="window.print()" class="tombol tombol-utama tombol-kecil">⬇ Simpan PDF / Cetak</button>
    </div>
    @include('laporan.partials.'.($sesi->modul->kode === 'kepribadian' ? 'kepribadian' : ($sesi->modul->kode === 'kekuatan' ? 'kekuatan' : 'area')))
    <p class="kecil muted" style="margin-top:30px">Laporan ini disusun untuk {{ $sesi->nama }} pada {{ $sesi->created_at->translatedFormat('d F Y') }}. Isinya adalah alat refleksi diri, bukan diagnosis psikologis. Manusia bisa berubah dan bertumbuh; gunakan laporan ini sebagai cermin, bukan label.</p>
</div>
@endsection
