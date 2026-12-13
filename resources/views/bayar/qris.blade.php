@extends('layouts.app')

@section('judul', 'Pembayaran QRIS')

@push('kepala')<meta name="robots" content="noindex">@endpush

@section('isi')
@php
    $pesanWa = 'Assalamu\'alaikum, saya sudah membayar laporan '.$sesi->modul->nama.' dengan order '.$order->order_id.' sebesar '.$order->jumlahRupiah().' atas nama '.$order->nama.'.';
@endphp
<section class="seksi">
    <div class="wadah-sempit">
        @include('partials.pesan')
        <div class="kartu tengah">
            <span class="label-seksi">Pembayaran QRIS · Order {{ $order->order_id }}</span>

            @if ($order->status === 'lunas')
                <div style="font-size:3rem">✅</div>
                <h2>Pembayaran terverifikasi</h2>
                <p class="muted">Laporan lengkapmu sudah terbuka.</p>
                <a href="{{ route('laporan.show', $sesi) }}" class="tombol tombol-utama">Buka laporan lengkap →</a>
            @elseif ($order->status !== 'pending')
                <h2>Order ini sudah tidak berlaku</h2>
                <form method="POST" action="{{ route('bayar.buat', $sesi) }}">@csrf<input type="hidden" name="metode" value="qris"><button class="tombol tombol-utama">Buat pembayaran baru</button></form>
            @elseif ($order->bukti_bayar)
                <div style="font-size:3rem">⏳</div>
                <h2>Menunggu verifikasi admin</h2>
                <p class="muted">Bukti pembayaranmu sudah kami terima pada {{ $order->bukti_dikirim_at?->translatedFormat('d F Y H:i') }}. Setelah diverifikasi, laporan otomatis terbuka dan tautannya dikirim ke {{ $order->email }}.</p>
                <p class="kecil muted">Halaman ini bisa kamu buka lagi kapan saja untuk melihat status.</p>
                @if ($qris['wa'])
                    <a class="tombol tombol-garis" target="_blank" rel="noopener" href="https://wa.me/{{ $qris['wa'] }}?text={{ rawurlencode($pesanWa) }}">Konfirmasi via WhatsApp</a>
                @endif
            @else
                <h2>Scan untuk membayar</h2>
                <p class="muted">Bayar <strong>tepat</strong> sejumlah</p>
                <div class="harga" style="color:var(--hijau)">{{ $order->jumlahRupiah() }}</div>
                @if ($qris['gambar'])
                    <img src="{{ asset($qris['gambar']) }}" alt="Kode QRIS {{ $qris['nama'] }}" style="width:min(320px,100%); border-radius:16px; border:1px solid var(--garis); margin:16px auto; display:block; background:#fff">
                @endif
                <p class="kecil muted">a.n. <strong>{{ $qris['nama'] }}</strong> · bisa dibayar dengan semua aplikasi bank & e-wallet yang mendukung QRIS.</p>
                @if ($qris['instruksi'])<p class="kecil" style="white-space:pre-line">{{ $qris['instruksi'] }}</p>@endif

                <form method="POST" action="{{ route('bayar.qris.bukti', $order->order_id) }}" enctype="multipart/form-data" class="kartu-polos" style="text-align:left; margin-top:20px">
                    @csrf
                    <div class="isian">
                        <label for="bukti">Unggah bukti pembayaran</label>
                        <input type="file" id="bukti" name="bukti" accept="image/png,image/jpeg,image/webp" required>
                        <div class="kecil muted">Tangkapan layar transaksi berhasil. JPG/PNG, maksimal 4 MB.</div>
                    </div>
                    <button class="tombol tombol-utama tombol-blok">Kirim bukti pembayaran</button>
                </form>
                @if ($qris['wa'])
                    <p class="kecil" style="margin-top:14px">Ada kendala? <a target="_blank" rel="noopener" href="https://wa.me/{{ $qris['wa'] }}?text={{ rawurlencode($pesanWa) }}">Hubungi admin via WhatsApp</a></p>
                @endif
            @endif
            <p style="margin-top:16px"><a href="{{ route('hasil.show', $sesi) }}" class="kecil">← Kembali ke hasil</a></p>
        </div>
    </div>
</section>
@endsection
