@extends('layouts.admin')
@section('judul', 'Dashboard')
@section('isi')
@php $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.'); @endphp
@if ($menungguVerifikasi)
    <div class="pesan pesan-info">Ada <strong>{{ $menungguVerifikasi }}</strong> pembayaran QRIS manual yang menunggu verifikasi. <a href="{{ route('admin.order', ['verifikasi' => 1]) }}">Periksa sekarang →</a></div>
@endif
<div class="grid grid-4 statistik" style="margin-bottom:20px">
    <div class="kartu-polos"><div class="kecil muted">Total tes selesai</div><div class="angka">{{ number_format($totalSesi, 0, ',', '.') }}</div><div class="kecil muted">{{ $sesiHariIni }} hari ini</div></div>
    <div class="kartu-polos"><div class="kecil muted">Order lunas</div><div class="angka">{{ number_format($orderLunas, 0, ',', '.') }}</div><div class="kecil muted">Konversi {{ $konversi }}%</div></div>
    <div class="kartu-polos"><div class="kecil muted">Pendapatan bulan ini</div><div class="angka">{{ $rp($pendapatanBulanIni) }}</div></div>
    <div class="kartu-polos"><div class="kecil muted">Total pendapatan</div><div class="angka">{{ $rp($pendapatan) }}</div></div>
</div>
<div class="grid grid-2" style="margin-bottom:20px">
    <div class="kartu-polos">
        <h3>Per modul</h3>
        <table class="tabel"><thead><tr><th>Modul</th><th>Tes</th><th>Laporan terbuka</th></tr></thead><tbody>
            @foreach ($perModul as $m)<tr><td>{{ $m->nama }}</td><td>{{ $m->sesi_count }}</td><td>{{ $m->terbuka_count }}</td></tr>@endforeach
        </tbody></table>
    </div>
    <div class="kartu-polos">
        <h3>Tipe kepribadian terbanyak</h3>
        @forelse ($tipeTeratas as $t)
            <div class="dimensi"><div class="dimensi-atas"><span class="aktif">{{ $t->hasil_kode }} · {{ \App\Data\Tipe::DATA[$t->hasil_kode]['nama'] ?? '' }}</span><span class="pasif">{{ $t->jumlah }}</span></div><div class="batang batang-area kuat"><i style="width: {{ round($t->jumlah / max($tipeTeratas->max('jumlah'), 1) * 100) }}%"></i></div></div>
        @empty
            <p class="muted">Belum ada data.</p>
        @endforelse
    </div>
</div>
<h3>Order terbaru</h3>
@include('admin.partials.tabel-order', ['order' => $orderTerbaru])
@endsection
