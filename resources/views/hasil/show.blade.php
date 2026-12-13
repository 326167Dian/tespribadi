@extends('layouts.app')

@section('judul', 'Hasil '.$sesi->modul->nama)

@section('isi')
@php
    $isiLaporan = [
        'kepribadian' => ['Ringkasan & empat dimensimu', 'Cara berpikir & mengambil keputusan', 'Emosi, stres & cara pulih', 'Gaya komunikasi & konflik', 'Cinta, pernikahan & keluarga', 'Pertemanan', 'Kecocokan dengan 16 tipe', 'Karier & lingkungan kerja ideal', 'Kerja tim & kepemimpinan', 'Uang & cara belajar', 'Refleksi islami untuk tipemu', 'Rencana pengembangan 30 hari'],
        'kekuatan' => ['Peringkat 10 kekuatan karakter', 'Cara memakai 3 kekuatan utama', 'Tanda kekuatan dipakai berlebihan', 'Area yang bisa dikembangkan', 'Nilai islami tiap kekuatan', 'Rencana 30 hari memakai kekuatan'],
        'purpose' => ['Skor tiap area & artinya', 'Saran sesuai kondisimu', 'Area prioritas untuk dikembangkan', 'Pertanyaan refleksi', 'Rencana pengembangan 30 hari'],
        'muslim' => ['Peta lima area muhasabah', 'Saran per area sesuai kondisimu', 'Dua area prioritas perbaikan', 'Amalan kecil yang konsisten', 'Rencana perbaikan 30 hari'],
    ][$sesi->modul->kode];
@endphp

<div class="wadah-sempit" style="padding-top:28px">
    @include('partials.pesan')
    @if (session('baru'))
        <div class="pesan pesan-sukses">Hasilmu sudah siap, {{ $sesi->namaDepan() }}. Simpan tautan halaman ini agar bisa dibuka kembali kapan saja.</div>
    @endif
</div>

@include('hasil.partials.'.($sesi->modul->kode === 'kepribadian' ? 'kepribadian' : ($sesi->modul->kode === 'kekuatan' ? 'kekuatan' : 'area')))

<section class="seksi" style="padding-top:12px">
    <div class="wadah-sempit">
        @if ($sesi->laporanTerbuka())
            <div class="paywall tengah">
                <h2>Laporan lengkapmu sudah terbuka</h2>
                <p>Baca, cetak, atau simpan sebagai PDF kapan saja.</p>
                <a href="{{ route('laporan.show', $sesi) }}" class="tombol tombol-emas">Buka laporan lengkap →</a>
            </div>
        @else
            <div class="paywall" id="beli">
                <span class="label-seksi">Laporan lengkap</span>
                <h2>Pahami dirimu lebih dalam, {{ $sesi->namaDepan() }}</h2>
                <p>Hasil singkat di atas baru permukaannya. Laporan lengkap membahas:</p>
                <ul>@foreach ($isiLaporan as $i)<li>{{ $i }}</li>@endforeach</ul>
                <div style="display:flex; align-items:center; justify-content:space-between; gap:18px; flex-wrap:wrap; margin-top:20px">
                    <div>
                        <div class="harga">{{ $sesi->modul->hargaRupiah() }}</div>
                        <div class="kecil" style="opacity:.8">Sekali bayar · tanpa langganan · akses selamanya</div>
                    </div>
                    <form method="POST" action="{{ route('bayar.buat', $sesi) }}">
                        @csrf
                        <button class="tombol tombol-emas">Buka laporan lengkap →</button>
                    </form>
                </div>
                <p class="kecil" style="margin:14px 0 0; opacity:.75">Bayar dengan QRIS, e-wallet, virtual account, atau kartu.</p>
            </div>
        @endif

        @auth
            @if (! auth()->user()->is_admin && ! $sesi->user_id)
                <form method="POST" action="{{ route('akun.klaim', $sesi) }}" class="kartu-polos" style="margin-top:24px; display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap">
                    @csrf
                    <span>Simpan hasil ini ke akun <strong>{{ '@'.auth()->user()->username }}</strong>?</span>
                    <button class="tombol tombol-utama tombol-kecil">Simpan ke akunku</button>
                </form>
            @endif
        @endauth
        <div class="kartu-polos" style="margin-top:24px">
            <strong>Tautan hasilmu</strong>
            <p class="kecil muted" style="margin:4px 0 8px">Simpan tautan ini. Siapa pun yang memiliki tautan ini dapat melihat hasilmu.</p>
            <input type="text" readonly value="{{ route('hasil.show', $sesi) }}" onclick="this.select()" style="width:100%; padding:10px 12px; border-radius:10px; border:1.5px solid var(--garis); font:inherit; background:#fff">
        </div>

        @if ($modulLain->isNotEmpty())
            <h3 style="margin-top:36px">Lanjutkan mengenal dirimu</h3>
            <div class="grid grid-3">
                @foreach ($modulLain as $m)
                    <a href="{{ route('tes.show', $m) }}" class="kartu-tipe"><div class="nama" style="color:var(--hijau); font-weight:700">{{ $m->nama }}</div><div class="kecil muted">{{ $m->tagline }}</div></a>
                @endforeach
            </div>
        @endif

        <p class="kecil muted" style="margin-top:28px">Hasil ini adalah alat refleksi diri, bukan diagnosis psikologis. Jika kamu sedang mengalami tekanan emosional yang berat, jangan ragu menghubungi psikolog atau tenaga profesional.</p>
    </div>
</section>
@endsection
