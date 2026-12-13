@extends('layouts.app')

@section('judul', $tipe['kode'].' · '.$tipe['nama'])
@section('deskripsi', $tipe['tagline'])

@section('isi')
<section class="hasil-kepala">
    <div class="wadah-sempit">
        <span class="label-seksi">{{ $kelompok['nama'] }}</span>
        <div class="tipe-besar" style="color: {{ $kelompok['warna'] }}">{{ $tipe['kode'] }}</div>
        <h1 style="font-size:1.9rem">{{ $tipe['nama'] }}</h1>
        <p class="muted" style="font-size:1.1rem">{{ $tipe['tagline'] }}</p>
        <div class="kartu" style="margin:20px 0">
            <p>{{ $tipe['ringkasan'] }}</p>
            <div class="grid grid-2">
                @foreach ($huruf as $h)
                    <div><strong style="color:var(--hijau)">{{ $h['huruf'] }} · {{ $h['nama'] }}</strong><div class="kecil muted">{{ $h['singkat'] }}</div></div>
                @endforeach
            </div>
        </div>
        <div class="grid grid-2">
            <div class="kartu-polos"><h3>Kekuatan</h3><ul class="daftar-cek">@foreach ($tipe['kekuatan'] as $k)<li>{{ $k }}</li>@endforeach</ul></div>
            <div class="kartu-polos"><h3>Titik buta</h3><ul class="daftar-cek waspada">@foreach ($tipe['titik_buta'] as $k)<li>{{ $k }}</li>@endforeach</ul></div>
        </div>
        <div class="paywall tengah" style="margin:28px 0 60px">
            <h2>Apakah kamu {{ $tipe['kode'] }}?</h2>
            <p>Ikuti tesnya untuk mengetahui tipemu yang sebenarnya, lengkap dengan persentase tiap dimensi.</p>
            @if ($modul)<a href="{{ route('tes.show', $modul) }}" class="tombol tombol-emas">Mulai tes kepribadian →</a>@endif
        </div>
    </div>
</section>
@endsection
