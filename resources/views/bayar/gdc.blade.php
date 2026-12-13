@extends('layouts.app')

@section('judul', 'Bayar dengan QRIS')

@push('kepala')<meta name="robots" content="noindex">@endpush

@section('isi')
<section class="seksi">
    <div class="wadah-sempit">
        @include('partials.pesan')
        <div class="kartu tengah">
            <span class="label-seksi">Pembayaran QRIS · Order {{ $order->order_id }}</span>
            <h2>Laporan {{ $sesi->modul->nama }}</h2>

            @if ($order->status === 'pending')
                <div id="status-bayar" class="pesan pesan-info">⏳ Menunggu pembayaran...</div>
                <div id="qr" style="display:flex; justify-content:center; margin:10px 0" aria-label="Kode QRIS"></div>
                <noscript><p class="kecil">Aktifkan JavaScript untuk menampilkan kode QR.</p></noscript>
                <a id="unduh-qr" class="tombol tombol-garis tombol-kecil" href="#" hidden>Unduh gambar QR</a>
                <div class="harga" style="color:var(--hijau); margin-top:14px">{{ $order->jumlahRupiah() }}</div>
                <p class="kecil muted">Scan dengan m-banking atau e-wallet apa pun yang mendukung QRIS.<br>
                    QR berlaku sampai pukul <strong>{{ $order->kedaluwarsa_at->format('H:i') }}</strong>. Jangan tutup halaman ini; status diperbarui otomatis.</p>
                <p class="kecil muted">Di HP: unduh gambar QR, lalu pilih "upload dari galeri" di aplikasi pembayaranmu.</p>
            @elseif ($order->status === 'kedaluwarsa')
                <div class="pesan pesan-galat">QR sudah kedaluwarsa. Buat QR baru untuk melanjutkan.</div>
                <form method="POST" action="{{ route('bayar.buat', $sesi) }}">@csrf<input type="hidden" name="metode" value="gdc"><button class="tombol tombol-utama">Buat QR baru</button></form>
            @else
                <div class="pesan pesan-galat">Pembayaran gagal atau dibatalkan. Tidak ada dana yang ditarik dari transaksi gagal.</div>
                <form method="POST" action="{{ route('bayar.buat', $sesi) }}">@csrf<input type="hidden" name="metode" value="gdc"><button class="tombol tombol-utama">Coba lagi</button></form>
            @endif

            <p style="margin-top:16px"><a href="{{ route('hasil.show', $sesi) }}" class="kecil">← Kembali ke hasil</a></p>
        </div>
    </div>
</section>
@endsection

@if ($order->status === 'pending')
@push('skrip')
<script src="{{ asset('js/qrcode-generator.js') }}"></script>
<script>
(function () {
    // Gambar QR dibuat di browser dari qrContent GDC (pustaka qrcode-generator, MIT).
    var wadah = document.getElementById('qr');
    try {
        var qr = qrcode(0, 'M');
        qr.addData(@json($order->qr_content));
        qr.make();
        var dataUrl = qr.createDataURL(7, 4);
        wadah.innerHTML = '<img src="' + dataUrl + '" alt="Kode QRIS" style="width:min(280px,100%); image-rendering:pixelated; border-radius:12px; border:1px solid var(--garis)">';
        var a = document.getElementById('unduh-qr');
        a.href = dataUrl; a.download = 'qris-{{ $order->order_id }}.gif'; a.hidden = false;
    } catch (e) {
        wadah.innerHTML = '<p class="kecil">Kode QR gagal ditampilkan. Muat ulang halaman ini.</p>';
    }

    var statusUrl = @json(route('bayar.gdc.status', $order->order_id));
    var kotak = document.getElementById('status-bayar');
    var batas = new Date(@json($order->kedaluwarsa_at->toIso8601String())).getTime();

    function cek() {
        fetch(statusUrl, { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (d.status === 'lunas' && d.redirect) {
                    kotak.className = 'pesan pesan-sukses';
                    kotak.textContent = '✅ Pembayaran diterima! Membuka laporan...';
                    window.location = d.redirect;
                    return;
                }
                if (d.status !== 'pending') { window.location.reload(); return; }
                if (Date.now() > batas + 5000) { window.location.reload(); return; }
                setTimeout(cek, 4000);
            })
            .catch(function () { setTimeout(cek, 6000); });
    }
    setTimeout(cek, 4000);
})();
</script>
@endpush
@endif
