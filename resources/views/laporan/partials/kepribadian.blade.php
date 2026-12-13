@php
    $t = $data['tipe']; $k = $data['kelompok']; $h = $data['huruf'];
    $bab = ['Ringkasan Tipemu', 'Empat Dimensimu', 'Kekuatan & Titik Buta', 'Cara Berpikir & Memutuskan', 'Emosi, Stres & Pemulihan', 'Komunikasi', 'Konflik', 'Cinta & Pernikahan', 'Keluarga & Pengasuhan', 'Pertemanan', 'Kecocokan dengan 16 Tipe', 'Karier & Lingkungan Kerja', 'Kerja Tim & Kepemimpinan', 'Uang & Keputusan', 'Cara Belajar', 'Pengembangan Diri', 'Refleksi Islami', 'Rencana 30 Hari'];
    $warnaTipe = fn ($kode) => \App\Data\Tipe::kelompok($kode)['warna'];
@endphp

<div class="laporan-sampul">
    <div class="label-seksi">Laporan Kepribadian · {{ config('app.name') }}</div>
    <div class="tipe-besar" style="color: var(--emas-muda)">{{ $t['kode'] }}</div>
    <h1 style="font-size:2rem">{{ $t['nama'] }}</h1>
    <p style="opacity:.85; max-width:30em">{{ $t['tagline'] }}</p>
    <p style="margin:24px 0 0">Disusun khusus untuk <strong>{{ $sesi->nama }}</strong><br><span class="kecil" style="opacity:.75">{{ $k['nama'] }} · {{ $sesi->created_at->translatedFormat('d F Y') }}</span></p>
</div>

<div class="kartu-polos" style="margin-top:24px">
    <strong>Daftar isi</strong>
    <ol class="daftar-isi" style="margin-top:10px">@foreach ($bab as $i => $b)<li><a href="#bab-{{ $i + 1 }}">{{ $b }}</a></li>@endforeach</ol>
</div>

<section class="bab" id="bab-1">
    <div class="bab-no">Bab 1</div><h2>Ringkasan Tipemu</h2>
    <p>{{ $t['ringkasan'] }}</p>
    <p class="muted">Kamu termasuk kelompok <strong style="color: {{ $k['warna'] }}">{{ $k['nama'] }}</strong>: {{ $k['deskripsi'] }}</p>
</section>

<section class="bab" id="bab-2">
    <div class="bab-no">Bab 2</div><h2>Empat Dimensimu</h2>
    <p class="muted">Persentase menunjukkan seberapa kuat kecenderunganmu. Angka mendekati 50% berarti kamu cukup seimbang di kedua sisi dan bisa menyesuaikan diri dengan situasi.</p>
    @foreach ($data['dimensi'] as $d)
        <div class="kartu-polos" style="margin-bottom:14px">
            <strong>{{ $d['judul'] }}: {{ $d['huruf']['nama'] }} ({{ $d['dominan'] }}) — {{ $d['persen'] }}%</strong>
            @include('partials.batang-dimensi', ['d' => $d])
            <p style="margin:0">{{ $d['huruf']['arti'] }}</p>
            @if ($d['persen'] < 60)<p class="kecil muted" style="margin:8px 0 0">Skormu di dimensi ini cukup seimbang, jadi kamu juga cukup nyaman dengan sisi {{ $d['dominan'] === $d['kiri'] ? $d['nama_kanan'] : $d['nama_kiri'] }}.</p>@endif
        </div>
    @endforeach
</section>

<section class="bab" id="bab-3">
    <div class="bab-no">Bab 3</div><h2>Kekuatan & Titik Buta</h2>
    <div class="grid grid-2">
        <div><h3>Kekuatan</h3><ul class="daftar-cek">@foreach ($t['kekuatan'] as $x)<li>{{ $x }}</li>@endforeach</ul></div>
        <div><h3>Titik buta</h3><ul class="daftar-cek waspada">@foreach ($t['titik_buta'] as $x)<li>{{ $x }}</li>@endforeach</ul></div>
    </div>
    <p class="muted" style="margin-top:14px">Titik buta bukan cacat, melainkan sisi lain dari kekuatanmu yang muncul saat dipakai berlebihan atau di situasi yang kurang tepat.</p>
</section>

<section class="bab" id="bab-4">
    <div class="bab-no">Bab 4</div><h2>Cara Berpikir & Memutuskan</h2>
    <p>{{ $h['sn']['berpikir'] }}</p>
    <p>{{ $h['tf']['berpikir'] }}</p>
</section>

<section class="bab" id="bab-5">
    <div class="bab-no">Bab 5</div><h2>Emosi, Stres & Pemulihan</h2>
    <p>{{ $t['stres'] }}</p>
    <p>{{ $h['ei']['pemulihan'] }}</p>
</section>

<section class="bab" id="bab-6">
    <div class="bab-no">Bab 6</div><h2>Komunikasi</h2>
    <p>{{ $h['ei']['komunikasi'] }}</p>
    <p>{{ $h['tf']['komunikasi'] }}</p>
</section>

<section class="bab" id="bab-7">
    <div class="bab-no">Bab 7</div><h2>Konflik</h2>
    <p>{{ $h['tf']['konflik'] }}</p>
    <p>{{ $h['jp']['konflik'] }}</p>
</section>

<section class="bab" id="bab-8">
    <div class="bab-no">Bab 8</div><h2>Cinta & Pernikahan</h2>
    <p>{{ $t['relasi'] }}</p>
    <p>{{ $h['tf']['relasi'] }}</p>
</section>

<section class="bab" id="bab-9">
    <div class="bab-no">Bab 9</div><h2>Keluarga & Pengasuhan</h2>
    <p>{{ $h['jp']['keluarga'] }}</p>
    <p class="muted">Dalam keluarga, setiap anggota punya tipe berbeda. Kenali tipe pasangan dan anak-anakmu agar kamu bisa menyesuaikan cara berkomunikasi dan memberi kasih sayang.</p>
</section>

<section class="bab" id="bab-10">
    <div class="bab-no">Bab 10</div><h2>Pertemanan</h2>
    <p>{{ $h['ei']['pertemanan'] }}</p>
</section>

<section class="bab" id="bab-11">
    <div class="bab-no">Bab 11</div><h2>Kecocokan dengan 16 Tipe</h2>
    <p class="muted">Setiap pasangan tipe bisa berhasil. Pengelompokan ini hanya menunjukkan seberapa mudah kalian saling memahami di awal.</p>
    @foreach (['mudah' => 'Mudah nyambung', 'melengkapi' => 'Saling melengkapi', 'usaha' => 'Perlu usaha lebih untuk saling memahami'] as $kunci => $judul)
        <h3 style="margin-top:16px">{{ $judul }}</h3>
        <div>@foreach ($data['kecocokan'][$kunci] as $kode)<a class="tipe-mini" style="background: {{ $warnaTipe($kode) }}" href="{{ route('tipe', strtolower($kode)) }}">{{ $kode }}</a>@endforeach</div>
    @endforeach
</section>

<section class="bab" id="bab-12">
    <div class="bab-no">Bab 12</div><h2>Karier & Lingkungan Kerja</h2>
    <p>{{ $t['lingkungan'] }}</p>
    <p>{{ $h['jp']['kerja'] }}</p>
    <h3>Bidang yang sering cocok</h3>
    <div>@foreach ($t['karier'] as $c)<span class="pil" style="margin:3px">{{ $c }}</span>@endforeach</div>
    <p class="kecil muted" style="margin-top:12px">Ini bukan batasan. Siapa pun bisa unggul di bidang apa pun; daftar ini menunjukkan tempat energimu cenderung paling mengalir.</p>
</section>

<section class="bab" id="bab-13">
    <div class="bab-no">Bab 13</div><h2>Kerja Tim & Kepemimpinan</h2>
    <p>{{ $t['memimpin'] }}</p>
</section>

<section class="bab" id="bab-14">
    <div class="bab-no">Bab 14</div><h2>Uang & Keputusan</h2>
    <p>{{ $h['sn']['uang'] }}</p>
    <p>{{ $h['jp']['uang'] }}</p>
</section>

<section class="bab" id="bab-15">
    <div class="bab-no">Bab 15</div><h2>Cara Belajar</h2>
    <p>{{ $h['sn']['belajar'] }}</p>
</section>

<section class="bab" id="bab-16">
    <div class="bab-no">Bab 16</div><h2>Pengembangan Diri</h2>
    <ul class="daftar-cek">@foreach ($t['pengembangan'] as $x)<li>{{ $x }}</li>@endforeach</ul>
</section>

<section class="bab" id="bab-17">
    <div class="bab-no">Bab 17</div><h2>Refleksi Islami</h2>
    <div class="kutipan">{{ $t['refleksi'] }}</div>
    <p style="margin-top:14px" class="muted">Setiap orang berbuat sesuai dengan keadaannya masing-masing (makna QS. Al-Isra': 84). Mengenal karakter diri membantu kita memilih jalan kebaikan yang paling sesuai, sambil terus memperbaiki diri.</p>
</section>

<section class="bab" id="bab-18">
    <div class="bab-no">Bab 18</div><h2>Rencana 30 Hari</h2>
    @foreach ($t['rencana'] as $i => $r)
        <div class="minggu"><b>Pekan {{ $i + 1 }}</b><span>{{ $r }}</span></div>
    @endforeach
    <p class="muted" style="margin-top:14px">Tips: tulis rencana ini di tempat yang mudah terlihat, dan evaluasi setiap akhir pekan bersama orang yang kamu percaya.</p>
</section>
