@extends('layouts.app')

@section('judul', 'Pilih Metode Pembayaran')

@push('kepala')<meta name="robots" content="noindex">@endpush

@section('isi')
<section class="seksi">
    <div class="wadah-sempit">
        <div class="tengah" style="margin-bottom:24px">
            <span class="label-seksi">Pembayaran</span>
            <h2>Laporan {{ $sesi->modul->nama }}</h2>
            <div class="harga" style="color:var(--hijau)">{{ $sesi->modul->hargaRupiah() }}</div>
        </div>
        <div class="grid grid-2">
            <form method="POST" action="{{ route('bayar.buat', $sesi) }}" class="kartu kartu-modul">
                @csrf <input type="hidden" name="metode" value="gdc">
                <div class="ikon">⚡</div>
                <h3>QRIS otomatis</h3>
                <p class="muted kecil">Scan QRIS dari m-banking atau e-wallet apa pun. Laporan <strong>langsung terbuka</strong> begitu pembayaran diterima, tanpa perlu kirim bukti.</p>
                <div class="bawah"><span class="pil">Disarankan</span><button class="tombol tombol-utama tombol-kecil">Pilih</button></div>
            </form>
            <form method="POST" action="{{ route('bayar.buat', $sesi) }}" class="kartu kartu-modul">
                @csrf <input type="hidden" name="metode" value="qris">
                <div class="ikon">📱</div>
                <h3>QRIS manual</h3>
                <p class="muted kecil">Scan kode QRIS kami, lalu unggah bukti pembayaran. Laporan dibuka setelah <strong>diverifikasi admin</strong>.</p>
                <div class="bawah"><span class="pil pil-emas">Perlu verifikasi</span><button class="tombol tombol-garis tombol-kecil">Pilih</button></div>
            </form>
        </div>
        <p class="tengah" style="margin-top:20px"><a href="{{ route('hasil.show', $sesi) }}" class="kecil">← Kembali ke hasil</a></p>
    </div>
</section>
@endsection
