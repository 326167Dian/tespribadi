<section class="hasil-kepala">
    <div class="wadah-sempit">
        <span class="label-seksi">Hasil {{ $sesi->modul->nama }}</span>
        <h1 style="font-size:2rem">Area terkuatmu: {{ $data['terkuat']['nama'] }} {{ $data['terkuat']['ikon'] }}</h1>
        <p class="muted">{{ $data['terkuat']['saran'] }}</p>
        <div class="kartu" style="margin-top:20px">
            @foreach ($data['daftar'] as $a)
                <div class="dimensi">
                    <div class="dimensi-atas"><span class="aktif">{{ $a['ikon'] }} {{ $a['nama'] }}</span><span class="pasif">{{ $a['persen'] }}% · {{ $a['label'] }}</span></div>
                    <div class="batang batang-area {{ $a['level'] }}"><i style="width: {{ $a['persen'] }}%"></i></div>
                </div>
            @endforeach
        </div>
        <div class="kartu-polos" style="margin-top:20px">
            <h3>Area yang paling butuh perhatian</h3>
            <ul class="daftar-cek waspada">@foreach ($data['fokus'] as $a)<li><strong>{{ $a['nama'] }}</strong> — {{ $a['deskripsi'] }}</li>@endforeach</ul>
        </div>
    </div>
</section>
