@php $muslim = $sesi->modul->kode === 'muslim'; @endphp
<div class="laporan-sampul">
    <div class="label-seksi">{{ $sesi->modul->nama }} · {{ config('app.name') }}</div>
    <h1 style="font-size:2.2rem">Peta {{ $muslim ? 'Muhasabah' : 'Purpose & Growth' }}mu</h1>
    <p style="opacity:.85">Skor rata-rata: {{ $data['rata'] }}% · Area terkuat: {{ $data['terkuat']['nama'] }}</p>
    <p style="margin:24px 0 0">Disusun khusus untuk <strong>{{ $sesi->nama }}</strong><br><span class="kecil" style="opacity:.75">{{ $sesi->created_at->translatedFormat('d F Y') }}</span></p>
</div>

@if ($muslim)
    <div class="kutipan" style="margin-top:24px">"Hisablah dirimu sebelum kamu dihisab" (atsar Umar bin Khattab). Muhasabah adalah tradisi para salaf untuk memperbaiki diri dengan jujur dan penuh harap kepada rahmat Allah.</div>
@endif

<section class="bab">
    <div class="bab-no">Bab 1</div><h2>Gambaran Umum</h2>
    @foreach ($data['daftar'] as $a)
        <div class="dimensi">
            <div class="dimensi-atas"><span class="aktif">{{ $a['ikon'] }} {{ $a['nama'] }}</span><span class="pasif">{{ $a['persen'] }}% · {{ $a['label'] }}</span></div>
            <div class="batang batang-area {{ $a['level'] }}"><i style="width: {{ $a['persen'] }}%"></i></div>
        </div>
    @endforeach
</section>

@foreach ($data['daftar'] as $i => $a)
    <section class="bab">
        <div class="bab-no">Area {{ $i + 1 }}</div><h2>{{ $a['ikon'] }} {{ $a['nama'] }} <span class="pil {{ $a['level'] === 'kuat' ? '' : ($a['level'] === 'cukup' ? 'pil-emas' : 'pil-koral') }}">{{ $a['label'] }} · {{ $a['persen'] }}%</span></h2>
        <p class="muted">{{ $a['deskripsi'] }}</p>
        <p>{{ $a['saran'] }}</p>
        <p><strong>Langkah konkret:</strong> {{ $a['langkah'] }}</p>
    </section>
@endforeach

<section class="bab">
    <div class="bab-no">Prioritas</div><h2>Fokus Pengembanganmu</h2>
    <p>Dua area dengan skor terendah adalah tempat terbaik untuk memulai: <strong>{{ $data['fokus'][0]['nama'] }}</strong> dan <strong>{{ $data['fokus'][1]['nama'] }}</strong>. Pilih satu dulu agar perubahan terasa ringan dan konsisten.</p>
    <h3>Pertanyaan refleksi</h3>
    <ul>
        <li>Apa satu hal kecil yang bisa aku mulai besok di area {{ $data['fokus'][0]['nama'] }}?</li>
        <li>Siapa yang bisa menemani dan mengingatkanku?</li>
        <li>Apa yang selama ini menghalangiku, dan bagaimana mengatasinya?</li>
    </ul>
</section>

<section class="bab">
    <div class="bab-no">Penutup</div><h2>Rencana 30 Hari</h2>
    <div class="minggu"><b>Pekan 1</b><span>{{ $data['fokus'][0]['langkah'] }}</span></div>
    <div class="minggu"><b>Pekan 2</b><span>Pertahankan kebiasaan pekan 1, lalu tambahkan: {{ lcfirst($data['fokus'][1]['langkah']) }}</span></div>
    <div class="minggu"><b>Pekan 3</b><span>Manfaatkan kekuatanmu di area {{ $data['terkuat']['nama'] }} untuk menopang area yang sedang kamu bangun.</span></div>
    <div class="minggu"><b>Pekan 4</b><span>Evaluasi: apa yang berhasil, apa yang perlu disesuaikan. Ulangi tes ini sebulan lagi untuk melihat perkembanganmu.</span></div>
    @if ($muslim)
        <p class="muted" style="margin-top:14px">Amal yang paling dicintai Allah adalah yang rutin walaupun sedikit (HR. Bukhari dan Muslim). Mulailah kecil, dan mohonlah pertolongan Allah untuk istiqamah.</p>
    @endif
</section>
