@extends('layouts.app')
@section('judul', 'Kebijakan Privasi')
@section('isi')
<section class="seksi"><div class="wadah-sempit">
    <h1 style="font-size:2rem">Kebijakan Privasi</h1>
    <p>{{ config('app.name') }} menghormati privasimu. Halaman ini menjelaskan data apa yang kami kumpulkan dan bagaimana kami menggunakannya.</p>
    <h3>Data yang kami kumpulkan</h3>
    <ul><li>Nama dan email yang kamu isi di akhir tes.</li><li>Jawaban tes dan hasil perhitungannya.</li><li>Data transaksi pembayaran (status dan nominal) dari pemroses pembayaran QRIS kami, serta bukti bayar bila kamu memakai QRIS manual. Kami tidak menyimpan data rekening atau akun e-walletmu.</li><li>Alamat IP untuk keamanan dan pencegahan penyalahgunaan.</li></ul>
    <h3>Penggunaan data</h3>
    <p>Data dipakai untuk menampilkan hasil, membuka laporan setelah pembayaran, mengirim tautan laporan ke emailmu, dan meningkatkan kualitas layanan secara agregat. Kami tidak menjual atau membagikan data pribadimu kepada pihak lain, kecuali pemroses pembayaran yang diperlukan untuk transaksi.</p>
    <h3>Kerahasiaan hasil</h3>
    <p>Hasil dan laporan dapat dibuka melalui tautan unik. Jaga tautan tersebut; siapa pun yang memilikinya dapat melihat hasilmu.</p>
    <h3>Penghapusan data</h3>
    <p>Kamu dapat meminta penghapusan data dengan menghubungi kami melalui email yang tercantum di situs ini.</p>
</div></section>
@endsection
