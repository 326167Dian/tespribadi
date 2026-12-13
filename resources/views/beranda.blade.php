@extends('layouts.app')

@section('judul', 'Kenali Dirimu')

@section('isi')
@php
    $contoh = \App\Data\Tipe::get('ENFJ');
    $warnaContoh = \App\Data\Tipe::kelompok('ENFJ')['warna'];
    $ikonModul = ['kepribadian' => '🧭', 'kekuatan' => '💪', 'purpose' => '🌱', 'muslim' => '🕌'];
@endphp

<section class="hero">
    <div class="wadah">
        <div>
            <span class="label-seksi">Personality & Potential Discovery</span>
            <h1>Kenali dirimu, <span class="sorot">bertumbuh</span> dengan lebih terarah.</h1>
            <p class="lead">Temukan karakter, kekuatan, makna hidup, dan arah pengembangan dirimu sebagai Muslim, lewat tes singkat dalam bahasa sehari-hari.</p>
            <div style="display:flex; gap:12px; flex-wrap:wrap">
                <a href="{{ route('tes.show', 'kepribadian') }}" class="tombol tombol-utama">Cek tipe kepribadianmu →</a>
                <a href="#modul" class="tombol tombol-garis">Lihat semua tes</a>
            </div>
            <div class="hero-meta">
                <span>± 7 menit</span><span>Tanpa akun</span><span>Hasil singkat gratis</span><span>Progres tersimpan di perangkatmu</span>
            </div>
        </div>
        <div class="profil-contoh">
            <div class="kartu">
                <div style="display:flex; align-items:center; gap:14px; margin-bottom:6px">
                    <span class="lencana-tipe" style="background: {{ $warnaContoh }}">ENFJ</span>
                    <div>
                        <div class="kecil muted">Contoh hasil · Aisyah, 27 th</div>
                        <strong style="color:var(--hijau)">{{ $contoh['nama'] }}</strong>
                    </div>
                </div>
                <p class="kecil muted" style="margin:10px 0 4px">{{ $contoh['tagline'] }}</p>
                @foreach ([['Ekstrovert (E)', 68, 'Introvert (I)'], ['Sensing (S)', 41, 'Intuition (N)'], ['Thinking (T)', 35, 'Feeling (F)'], ['Judging (J)', 72, 'Perceiving (P)']] as [$kiri, $persen, $kanan])
                    @php $kiriMenang = $persen >= 50; $tampil = $kiriMenang ? $persen : 100 - $persen; @endphp
                    <div class="dimensi">
                        <div class="dimensi-atas"><span class="{{ $kiriMenang ? 'aktif' : 'pasif' }}">{{ $persen }}% {{ $kiri }}</span><span class="{{ $kiriMenang ? 'pasif' : 'aktif' }}">{{ $kanan }} {{ 100 - $persen }}%</span></div>
                        <div class="batang"><i class="{{ $kiriMenang ? 'kiri' : 'kanan' }}" style="width: {{ $tampil }}%"></i></div>
                    </div>
                @endforeach
                <div class="pil" style="margin-top:8px">Kekuatan: Inspiratif · Peduli · Pandai membangun tim</div>
            </div>
        </div>
    </div>
</section>

<section class="seksi seksi-alt">
    <div class="wadah">
        <div class="judul-seksi tengah tengah">
            <span class="label-seksi">Pernah merasa begini?</span>
            <h2>Kadang yang kita butuhkan bukan berubah, tapi memahami diri.</h2>
        </div>
        <div class="grid grid-3">
            <div class="kartu-polos"><h3>😮‍💨 "Habis kumpul, kok capek banget?"</h3><p class="muted">Bisa jadi kamu tipe yang mengisi energi lewat waktu sendiri. Itu bukan kekurangan, melainkan cara kerja dirimu.</p></div>
            <div class="kartu-polos"><h3>💼 "Hampir resign, padahal kerjaannya bagus."</h3><p class="muted">Sering kali masalahnya bukan pekerjaannya, melainkan lingkungan yang tidak cocok dengan karaktermu.</p></div>
            <div class="kartu-polos"><h3>🤲 "Ingin lebih dekat dengan Allah, tapi mulai dari mana?"</h3><p class="muted">Muhasabah yang terarah membantu memilih satu langkah perbaikan yang paling sesuai untukmu.</p></div>
        </div>
    </div>
</section>

<section class="seksi" id="cara">
    <div class="wadah">
        <div class="judul-seksi">
            <span class="label-seksi">Cara kerja</span>
            <h2>Tiga langkah sederhana</h2>
        </div>
        <div class="grid grid-3">
            <div><div class="langkah-no">1</div><h3>Jawab pernyataan</h3><p class="muted">Pilih seberapa setuju kamu dengan setiap pernyataan. Jawab jujur sesuai dirimu sehari-hari, bukan yang ideal.</p></div>
            <div><div class="langkah-no">2</div><h3>Lihat hasil singkat</h3><p class="muted">Isi nama dan email, lalu hasil singkat langsung muncul: tipe, persentase tiap dimensi, kekuatan, dan hal yang perlu diwaspadai.</p></div>
            <div><div class="langkah-no">3</div><h3>Buka laporan lengkap</h3><p class="muted">Laporan mendalam tentang relasi, karier, keuangan, refleksi islami, hingga rencana 30 hari. Sekali bayar, tanpa langganan.</p></div>
        </div>
    </div>
</section>

<section class="seksi seksi-alt" id="modul">
    <div class="wadah">
        <div class="judul-seksi">
            <span class="label-seksi">Empat area utama</span>
            <h2>Pilih tes yang ingin kamu ikuti</h2>
            <p class="muted">Personality, Strength, Purpose, dan Growth: empat pertanyaan besar untuk mengenal diri.</p>
        </div>
        <div class="grid grid-2">
            @foreach ($modul as $m)
                <div class="kartu kartu-modul">
                    <div class="ikon">{{ $ikonModul[$m->kode] ?? '✨' }}</div>
                    <h3>{{ $m->nama }}</h3>
                    <p class="muted" style="margin-bottom:6px"><strong style="color:var(--teks)">{{ $m->tagline }}</strong></p>
                    <p class="muted kecil">{{ $m->deskripsi }}</p>
                    <div class="bawah">
                        <span class="kecil muted">{{ $m->pertanyaan_count }} pernyataan · ± {{ $m->durasi_menit }} menit</span>
                        <a href="{{ route('tes.show', $m) }}" class="tombol tombol-utama tombol-kecil">Mulai</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="seksi" id="tipe">
    <div class="wadah">
        <div class="judul-seksi">
            <span class="label-seksi">16 tipe kepribadian</span>
            <h2>Kamu yang mana?</h2>
            <p class="muted">Setiap tipe punya kekuatan dan tantangannya sendiri. Tidak ada tipe yang lebih baik dari yang lain.</p>
        </div>
        @foreach (\App\Data\Tipe::KELOMPOK as $kk => $k)
            <div class="kelompok-judul"><i style="background: {{ $k['warna'] }}"></i>{{ $k['nama'] }} <span class="muted kecil" style="font-weight:500">· {{ $k['deskripsi'] }}</span></div>
            <div class="grid grid-4">
                @foreach ($tipe as $kode => $t)
                    @continue(\App\Data\Tipe::kelompokKode($kode) !== $kk)
                    <a class="kartu-tipe" href="{{ route('tipe', strtolower($kode)) }}">
                        <div class="avatar" style="background: {{ $k['warna'] }}22">{{ \App\Data\Tipe::ikon($kode) }}</div>
                        <div class="kode" style="color: {{ $k['warna'] }}">{{ $kode }}</div>
                        <div class="nama">{{ $t['nama'] }}</div>
                    </a>
                @endforeach
            </div>
        @endforeach
    </div>
</section>

<section class="seksi seksi-gelap">
    <div class="wadah grid grid-2" style="align-items:center">
        <div>
            <span class="label-seksi">Isi laporan lengkap</span>
            <h2>Lebih dari sekadar empat huruf</h2>
            <p>Laporan kepribadian lengkap membahas cara berpikir, emosi dan stres, komunikasi, konflik, cinta dan pernikahan, keluarga, pertemanan, kecocokan dengan 16 tipe, karier, kepemimpinan, keuangan, cara belajar, refleksi islami, dan rencana 30 hari.</p>
            <a href="{{ route('tes.show', 'kepribadian') }}" class="tombol tombol-emas">Mulai sekarang</a>
        </div>
        <div class="kutipan" style="background:rgba(255,255,255,.08); color:#e9f1ec; border-color: var(--emas)">
            "Wahai manusia, sungguh Kami menciptakan kamu dari seorang laki-laki dan seorang perempuan, lalu Kami jadikan kamu berbangsa-bangsa dan bersuku-suku agar kamu saling mengenal."
            <div class="kecil" style="margin-top:8px; opacity:.8">QS. Al-Hujurat: 13</div>
        </div>
    </div>
</section>

<section class="seksi" id="faq">
    <div class="wadah-sempit">
        <div class="judul-seksi tengah"><span class="label-seksi">Pertanyaan umum</span><h2>FAQ</h2></div>
        <details class="faq"><summary>Apakah hasil tes ini diagnosis psikologis?</summary><p>Bukan. Tes ini adalah alat refleksi diri untuk memahami kecenderungan, bukan diagnosis kondisi psikologis. Jika kamu sedang mengalami masalah emosional yang berat, berkonsultasilah dengan psikolog atau tenaga profesional.</p></details>
        <details class="faq"><summary>Apakah ini sama dengan tes MBTI®?</summary><p>Bukan. Tes ini memakai empat dimensi kepribadian yang dikenal luas dalam psikologi, namun butir soal, nama tipe, dan isi laporannya disusun sendiri oleh {{ config('app.name') }}. MBTI® adalah merek dagang milik pihak lain dan tidak berafiliasi dengan kami.</p></details>
        <details class="faq"><summary>Berapa lama tesnya?</summary><p>Tes kepribadian berisi 48 pernyataan, sekitar 7 menit. Tes lain lebih singkat, sekitar 4–5 menit.</p></details>
        <details class="faq"><summary>Apakah saya perlu membuat akun?</summary><p>Tidak. Cukup isi nama dan email di akhir tes. Tautan hasil dan laporan akan bisa dibuka kembali dari tautan unik yang kami berikan.</p></details>
        <details class="faq"><summary>Bagaimana cara membayar laporan lengkap?</summary><p>Pembayaran memakai QRIS, jadi bisa dibayar dari aplikasi m-banking atau e-wallet apa pun (GoPay, OVO, DANA, ShopeePay, dan lainnya). Laporan terbuka setelah pembayaran berhasil, dan tautannya dikirim ke emailmu.</p></details>
        <details class="faq"><summary>Apakah data saya aman?</summary><p>Jawabanmu hanya dipakai untuk menghitung hasil dan tidak dibagikan ke pihak lain. Baca <a href="{{ route('privasi') }}">kebijakan privasi</a> kami.</p></details>
    </div>
</section>

<section class="seksi seksi-alt tengah">
    <div class="wadah-sempit">
        <h2>Mulai kenali dirimu hari ini</h2>
        <p class="muted">Allah tidak mengubah keadaan suatu kaum sampai mereka mengubah apa yang ada pada diri mereka sendiri (makna QS. Ar-Ra'd: 11). Perubahan dimulai dari mengenal diri.</p>
        <a href="{{ route('tes.show', 'kepribadian') }}" class="tombol tombol-utama">Cek tipe kepribadianmu →</a>
    </div>
</section>
@endsection
