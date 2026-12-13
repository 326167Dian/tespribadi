@extends('layouts.app')

@section('judul', $modul->nama)

@section('isi')
<form method="POST" action="{{ route('tes.simpan', $modul) }}" id="form-tes" data-kunci="tes-{{ $modul->kode }}" data-per-halaman="6" novalidate>
    @csrf
    <div class="tes-kepala">
        <div class="wadah-sempit">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px; gap:12px">
                <strong style="color:var(--hijau)">{{ $modul->nama }}</strong>
                <span class="kecil muted" id="teks-progres">0 / {{ $pertanyaan->count() }}</span>
            </div>
            <div class="progres"><i id="batang-progres"></i></div>
        </div>
    </div>

    <div class="wadah-sempit">
        @include('partials.pesan')

        <section class="halaman-tes aktif" data-halaman="intro" style="padding:36px 0">
            <h1 style="font-size:2rem">{{ $modul->nama }}</h1>
            <p class="muted">{{ $modul->deskripsi }}</p>
            <div class="kartu-polos" style="margin:20px 0">
                <strong>Petunjuk</strong>
                <ul class="muted" style="margin:8px 0 0; padding-left:1.2em">
                    <li>Ada {{ $pertanyaan->count() }} pernyataan, sekitar {{ $modul->durasi_menit }} menit.</li>
                    <li>Pilih lingkaran di kiri bila <strong>tidak setuju</strong> dan di kanan bila <strong>setuju</strong>. Lingkaran tengah berarti netral.</li>
                    <li>Jawablah sesuai dirimu yang sebenarnya sehari-hari, bukan yang kamu inginkan.</li>
                    <li>Progres tersimpan otomatis di perangkat ini, jadi kamu bisa melanjutkan nanti.</li>
                </ul>
            </div>
            @if ($modul->kode === 'muslim')
                <p class="pesan pesan-info">Muhasabah ini bukan penilaian kadar iman seseorang. Ia membantumu memilih langkah perbaikan yang paling sesuai. Hanya Allah yang mengetahui isi hati.</p>
            @endif
            <button type="button" class="tombol tombol-utama" data-aksi="mulai">Mulai tes →</button>
        </section>

        @foreach ($pertanyaan->chunk(6) as $i => $kelompok)
            <section class="halaman-tes" data-halaman="{{ $i }}">
                @foreach ($kelompok as $p)
                    <div class="soal" data-soal="{{ $p->id }}">
                        <p class="teks-soal">{{ $p->teks }}</p>
                        <div class="skala" role="radiogroup" aria-label="{{ $p->teks }}">
                            <span class="ujung kiri">Tidak setuju</span>
                            @for ($v = 1; $v <= 5; $v++)
                                <label class="s{{ $v }}" title="{{ ['Sangat tidak setuju', 'Tidak setuju', 'Netral', 'Setuju', 'Sangat setuju'][$v - 1] }}">
                                    <input type="radio" name="jawaban[{{ $p->id }}]" value="{{ $v }}" @checked(old("jawaban.{$p->id}") == $v)>
                                    <span class="bulat"></span>
                                </label>
                            @endfor
                            <span class="ujung kanan">Setuju</span>
                        </div>
                    </div>
                @endforeach
            </section>
        @endforeach

        <section class="halaman-tes" data-halaman="akhir" style="padding:36px 0">
            <h2>Hampir selesai! 🎉</h2>
            <p class="muted">Isi nama dan email untuk melihat hasilmu. Tautan hasil juga akan kami tampilkan agar bisa kamu buka kembali.</p>
            <div class="pesan pesan-galat" id="galat-akhir" hidden>Lengkapi nama, email, dan centang persetujuan terlebih dahulu.</div>
            <div class="kartu-polos">
                <div class="isian">
                    <label for="nama">Nama panggilan</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', auth()->user()?->is_admin ? '' : auth()->user()?->name) }}" maxlength="100" required autocomplete="given-name">
                </div>
                <div class="isian">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', auth()->user()?->is_admin ? '' : auth()->user()?->email) }}" maxlength="150" required autocomplete="email">
                </div>
                <label class="centang"><input type="checkbox" name="setuju" value="1" required @checked(old('setuju'))> Saya memahami bahwa hasil tes ini adalah alat refleksi diri, bukan diagnosis, dan menyetujui <a href="{{ route('privasi') }}" target="_blank">kebijakan privasi</a>.</label>
            </div>
        </section>

        <div class="navigasi-tes tidak-dicetak" id="navigasi" hidden>
            <button type="button" class="tombol tombol-garis" data-aksi="kembali">← Kembali</button>
            <button type="button" class="tombol tombol-utama" data-aksi="lanjut">Lanjut →</button>
            <button type="submit" class="tombol tombol-utama" id="tombol-kirim" hidden>Lihat hasilku →</button>
        </div>
    </div>
</form>
@endsection

@push('skrip')
<script src="{{ asset('js/tes.js') }}?v=1"></script>
@endpush
