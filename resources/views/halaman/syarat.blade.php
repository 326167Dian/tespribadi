@extends('layouts.app')
@section('judul', 'Syarat & Ketentuan')
@section('isi')
<section class="seksi"><div class="wadah-sempit">
    <h1 style="font-size:2rem">Syarat & Ketentuan</h1>
    <ol>
        <li>Tes di {{ config('app.name') }} adalah alat refleksi dan pengembangan diri, bukan alat diagnosis psikologis atau pengganti konsultasi dengan psikolog.</li>
        <li>Hasil bergantung pada kejujuran jawabanmu dan dapat berubah seiring waktu.</li>
        <li>Laporan lengkap adalah produk digital yang dibayar sekali dan dapat diakses melalui tautan unik.</li>
        <li>Karena laporan langsung terbuka setelah pembayaran berhasil, pembayaran yang sudah berhasil tidak dapat dikembalikan, kecuali terjadi kesalahan teknis dari pihak kami.</li>
        <li>Dilarang menyalin atau memperjualbelikan isi laporan tanpa izin.</li>
        <li>Muhasabah Pengembangan Diri Muslim tidak dimaksudkan untuk menilai kadar keimanan seseorang.</li>
    </ol>
</div></section>
@endsection
