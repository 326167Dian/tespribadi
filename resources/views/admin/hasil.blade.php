@extends('layouts.admin')
@section('judul', 'Hasil Tes')
@section('isi')
<form class="filter" method="GET">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email">
    <select name="modul"><option value="">Semua modul</option>@foreach ($modul as $m)<option value="{{ $m->id }}" @selected(request('modul') == $m->id)>{{ $m->nama }}</option>@endforeach</select>
    <button class="tombol tombol-utama tombol-kecil">Filter</button>
</form>
<div class="tabel-gulir">
<table class="tabel">
    <thead><tr><th>Peserta</th><th>Modul</th><th>Hasil</th><th>Laporan</th><th>Waktu</th><th></th></tr></thead>
    <tbody>
    @forelse ($sesi as $s)
        <tr>
            <td>{{ $s->nama }}<div class="kecil muted">{{ $s->email }}</div>@if ($s->user)<div class="kecil">👤 {{ '@'.$s->user->username }} · {{ $s->user->no_hp }}</div>@endif</td>
            <td>{{ $s->modul->nama }}</td>
            <td><strong>{{ $s->hasil_kode }}</strong></td>
            <td>{!! $s->laporanTerbuka() ? '<span class="pil">Terbuka</span>' : '<span class="pil pil-emas">Terkunci</span>' !!}</td>
            <td class="kecil">{{ $s->created_at->format('d/m/Y H:i') }}</td>
            <td class="kecil"><a href="{{ route('hasil.show', $s) }}" target="_blank">Hasil</a> · <a href="{{ route('laporan.show', $s) }}" target="_blank">Laporan</a></td>
        </tr>
    @empty
        <tr><td colspan="6" class="muted">Belum ada hasil tes.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="paginasi">{{ $sesi->links() }}</div>
@endsection
