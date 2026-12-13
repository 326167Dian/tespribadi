@extends('layouts.admin')
@section('judul', 'Soal: '.$modul->nama)
@section('isi')
@php $opsiDimensi = $modul->opsiDimensi(); @endphp
<div style="display:flex; justify-content:space-between; gap:12px; flex-wrap:wrap; align-items:center; margin-bottom:14px">
    <div>
        <a href="{{ route('admin.modul') }}" class="kecil">&larr; Modul &amp; Harga</a>
        <p class="kecil muted" style="margin-top:4px">{{ $pertanyaan->count() }} soal · {{ $pertanyaan->where('aktif', true)->count() }} aktif tampil di tes.</p>
    </div>
    <a href="{{ route('admin.modul.pertanyaan.create', $modul) }}" class="tombol tombol-utama tombol-kecil">+ Tambah soal</a>
</div>
<div class="tabel-gulir">
<table class="tabel">
    <thead>
        <tr>
            <th style="width:70px">Urutan</th>
            <th>Pernyataan</th>
            <th>Dimensi/Area</th>
            <th>{{ $modul->pakaiKutub() ? 'Kutub' : 'Terbalik' }}</th>
            <th>Status</th>
            <th style="white-space:nowrap">Aksi</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($pertanyaan as $i => $p)
        <tr>
            <td>
                {{ $p->urutan }}
                <div style="display:flex; flex-direction:column; gap:2px; margin-top:4px">
                    <form method="POST" action="{{ route('admin.modul.pertanyaan.naik', [$modul, $p]) }}">@csrf
                        <button class="tombol tombol-garis tombol-kecil" style="padding:2px 8px" @disabled($i === 0) title="Naikkan urutan">↑</button>
                    </form>
                    <form method="POST" action="{{ route('admin.modul.pertanyaan.turun', [$modul, $p]) }}">@csrf
                        <button class="tombol tombol-garis tombol-kecil" style="padding:2px 8px" @disabled($i === $pertanyaan->count() - 1) title="Turunkan urutan">↓</button>
                    </form>
                </div>
            </td>
            <td style="max-width:420px">{{ $p->teks }}</td>
            <td class="kecil">{{ $opsiDimensi[$p->dimensi] ?? $p->dimensi }}</td>
            <td>{{ $modul->pakaiKutub() ? $p->kutub : ($p->terbalik ? 'Ya' : 'Tidak') }}</td>
            <td>{!! $p->aktif ? '<span class="pil">Aktif</span>' : '<span class="pil pil-koral">Nonaktif</span>' !!}</td>
            <td style="white-space:nowrap">
                <a href="{{ route('admin.modul.pertanyaan.edit', [$modul, $p]) }}" class="tombol tombol-garis tombol-kecil">Ubah</a>
                <form method="POST" action="{{ route('admin.modul.pertanyaan.destroy', [$modul, $p]) }}" style="display:inline" onsubmit="return confirm('Hapus soal ini?')">
                    @csrf @method('DELETE')
                    <button class="tombol tombol-kecil" style="background:#fbe3dc; color:var(--merah)">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="muted">Belum ada soal untuk modul ini.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
