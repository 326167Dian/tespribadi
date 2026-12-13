@extends('layouts.app')

@section('judul', 'Akun Saya')

@push('kepala')<meta name="robots" content="noindex">@endpush

@section('isi')
<section class="seksi" style="padding-top:36px">
    <div class="wadah">
        <div style="display:flex; justify-content:space-between; align-items:flex-end; gap:16px; flex-wrap:wrap; margin-bottom:20px">
            <div>
                <span class="label-seksi">Akun Saya</span>
                <h1 style="font-size:2rem; margin:0">Assalamu'alaikum, {{ explode(' ', $user->name)[0] }}</h1>
                <p class="muted" style="margin:4px 0 0">{{ '@'.$user->username }} · {{ $user->email }}</p>
            </div>
            <form method="POST" action="{{ route('akun.keluar') }}">@csrf<button class="tombol tombol-garis tombol-kecil">Keluar</button></form>
        </div>
        @include('partials.pesan')

        <div class="grid akun-grid">
            <div>
                <h3>Hasil tes & laporanku</h3>
                @forelse ($sesi as $s)
                    <div class="kartu-polos" style="margin-bottom:12px; display:flex; justify-content:space-between; align-items:center; gap:14px; flex-wrap:wrap">
                        <div>
                            <strong style="color:var(--hijau)">{{ $s->modul->nama }}</strong>
                            <div class="kecil muted">{{ $s->created_at->translatedFormat('d F Y') }} · Hasil: <strong>{{ $s->modul->kode === 'kepribadian' ? $s->hasil_kode : str_replace('_', ' ', explode(',', $s->hasil_kode)[0]) }}</strong></div>
                        </div>
                        <div style="display:flex; gap:8px; flex-wrap:wrap">
                            <a href="{{ route('hasil.show', $s) }}" class="tombol tombol-garis tombol-kecil">Hasil singkat</a>
                            @if ($s->laporanTerbuka())
                                <a href="{{ route('laporan.show', $s) }}" class="tombol tombol-utama tombol-kecil">Laporan lengkap</a>
                            @else
                                <a href="{{ route('hasil.show', $s) }}#beli" class="tombol tombol-emas tombol-kecil">Buka laporan</a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="kartu-polos muted">Belum ada hasil tes di akunmu. <a href="{{ route('beranda') }}#modul">Mulai tes</a>.</div>
                @endforelse
                <p class="kecil muted">Tes yang kamu kerjakan saat sedang masuk akan otomatis tersimpan di sini.</p>
            </div>
            <form method="POST" action="{{ route('akun.perbarui') }}" class="kartu-polos">
                @csrf @method('PUT')
                <h3>Data akun</h3>
                <div class="isian"><label>Nomor HP</label><input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" required></div>
                <p class="kecil muted">Isi bagian di bawah hanya bila ingin mengganti password.</p>
                <div class="isian"><label>Password lama</label><input type="password" name="password_lama" autocomplete="current-password"></div>
                <div class="isian"><label>Password baru</label><input type="password" name="password" autocomplete="new-password"></div>
                <div class="isian"><label>Ulangi password baru</label><input type="password" name="password_confirmation" autocomplete="new-password"></div>
                <button class="tombol tombol-utama tombol-kecil">Simpan</button>
            </form>
        </div>
    </div>
</section>
@endsection
