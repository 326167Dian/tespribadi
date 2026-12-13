@extends('layouts.admin')
@section('judul', 'Pengaturan Pembayaran')
@section('isi')
<div class="kartu-polos" style="margin-bottom:20px">
    <strong>Status saat ini:</strong>
    @if ($tersedia)
        <span class="pil">Aktif: {{ collect($tersedia)->map(fn ($m) => $m === 'qris' ? 'QRIS manual' : 'GDC Pay')->implode(' + ') }}</span>
    @else
        <span class="pil pil-koral">Pembeli belum bisa membayar</span>
    @endif
    <ul class="kecil muted" style="margin:10px 0 0">
        <li>GDC Pay lewat hub <code>{{ $hubUrl }}</code>: {!! $hubSiap ? '<strong>API key cabang terpasang</strong>' : '<strong>belum aktif</strong>: isi HUBQRIS_API_KEY di .env' !!}</li>
        <li>Daftarkan cabang di admin hub dengan kode <code>{{ $hubKode }}</code> dan callback URL: <code>{{ route('hubqris.notifikasi') }}</code></li>
        <li>QRIS manual: {!! $qris['gambar'] ? '<strong>gambar QRIS sudah diunggah</strong>' : '<strong>gambar QRIS belum diunggah</strong>' !!}</li>
    </ul>
</div>

<form method="POST" action="{{ route('admin.pembayaran.update') }}" enctype="multipart/form-data" class="grid grid-2" style="align-items:start">
    @csrf @method('PUT')
    <div class="kartu-polos">
        <h3>Metode pembayaran</h3>
        @foreach ($pilihanMode as $nilai => $label)
            <label class="centang" style="margin-bottom:10px; color:var(--teks)"><input type="radio" name="pembayaran_mode" value="{{ $nilai }}" @checked($mode === $nilai)> {{ $label }}</label>
        @endforeach
        <p class="kecil muted" style="margin-top:10px">Metode hanya tampil ke pembeli bila syaratnya terpenuhi: GDC Pay butuh API key cabang hub di .env, QRIS manual butuh gambar QRIS.</p>
        <button class="tombol tombol-utama tombol-kecil">Simpan</button>
    </div>
    <div class="kartu-polos">
        <h3>QRIS manual</h3>
        @if ($qris['gambar'])<img src="{{ asset($qris['gambar']) }}" alt="QRIS" style="width:180px; border-radius:12px; border:1px solid var(--garis); margin-bottom:10px">@endif
        <div class="isian"><label>Gambar QRIS {{ $qris['gambar'] ? '(ganti)' : '' }}</label><input type="file" name="qris_gambar" accept="image/png,image/jpeg,image/webp"></div>
        <div class="isian"><label>Nama merchant di QRIS</label><input type="text" name="qris_nama" value="{{ old('qris_nama', $qris['nama']) }}" placeholder="mis. ERAMUSLIM"></div>
        <div class="isian"><label>No. WhatsApp konfirmasi</label><input type="text" name="wa_konfirmasi" value="{{ old('wa_konfirmasi', $qris['wa']) }}" placeholder="6281234567890"></div>
        <div class="isian"><label>Instruksi tambahan (opsional)</label><textarea name="qris_instruksi" rows="3" placeholder="mis. Verifikasi dilakukan setiap hari pukul 08.00–21.00 WIB.">{{ old('qris_instruksi', $qris['instruksi']) }}</textarea></div>
        <button class="tombol tombol-utama tombol-kecil">Simpan</button>
    </div>
</form>
@endsection
