<div class="laporan-sampul">
    <div class="label-seksi">Laporan Kekuatan Karakter · {{ config('app.name') }}</div>
    <h1 style="font-size:2.2rem">{{ collect($data['utama'])->pluck('nama')->implode(' · ') }}</h1>
    <p style="margin:24px 0 0">Disusun khusus untuk <strong>{{ $sesi->nama }}</strong><br><span class="kecil" style="opacity:.75">{{ $sesi->created_at->translatedFormat('d F Y') }}</span></p>
</div>

<section class="bab">
    <div class="bab-no">Bab 1</div><h2>Peringkat 10 Kekuatanmu</h2>
    @foreach ($data['daftar'] as $i => $k)
        <div class="dimensi">
            <div class="dimensi-atas"><span class="aktif">#{{ $i + 1 }} {{ $k['ikon'] }} {{ $k['nama'] }}</span><span class="pasif">{{ $k['persen'] }}%</span></div>
            <div class="batang batang-area {{ $i < 3 ? 'kuat' : ($i >= 8 ? 'rendah' : '') }}"><i style="width: {{ $k['persen'] }}%"></i></div>
        </div>
    @endforeach
</section>

@foreach ($data['utama'] as $i => $k)
    <section class="bab">
        <div class="bab-no">Kekuatan utama #{{ $i + 1 }}</div><h2>{{ $k['ikon'] }} {{ $k['nama'] }}</h2>
        <p>{{ $k['deskripsi'] }}</p>
        <h3>Cara memakainya</h3><p>{{ $k['pakai'] }}</p>
        <h3>Waspadai bila berlebihan</h3><p>{{ $k['waspada'] }}</p>
        <div class="kutipan">{{ $k['islami'] }}</div>
    </section>
@endforeach

<section class="bab">
    <div class="bab-no">Bab berikutnya</div><h2>Area yang Bisa Dikembangkan</h2>
    @foreach ($data['berkembang'] as $k)
        <div class="kartu-polos" style="margin-bottom:12px"><h3>{{ $k['ikon'] }} {{ $k['nama'] }} · {{ $k['persen'] }}%</h3><p>{{ $k['deskripsi'] }}</p><p class="muted" style="margin:0">Mulai dari langkah kecil: {{ lcfirst($k['pakai']) }}</p></div>
    @endforeach
</section>

<section class="bab">
    <div class="bab-no">Penutup</div><h2>Rencana 30 Hari</h2>
    @php $u = $data['utama']; $b = $data['berkembang'][0]; @endphp
    <div class="minggu"><b>Pekan 1</b><span>Amati kapan kamu paling sering memakai {{ $u[0]['nama'] }}. Catat tiga momennya.</span></div>
    <div class="minggu"><b>Pekan 2</b><span>Gunakan {{ $u[1]['nama'] }} secara sengaja untuk membantu satu orang atau menyelesaikan satu masalah.</span></div>
    <div class="minggu"><b>Pekan 3</b><span>Padukan {{ $u[2]['nama'] }} dengan pekerjaan atau aktivitas utamamu.</span></div>
    <div class="minggu"><b>Pekan 4</b><span>Latih {{ $b['nama'] }} lewat satu kebiasaan kecil setiap hari, lalu evaluasi hasilnya.</span></div>
</section>
