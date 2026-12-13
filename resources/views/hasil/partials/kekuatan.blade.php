<section class="hasil-kepala">
    <div class="wadah-sempit">
        <span class="label-seksi">Kekuatan karakter utamamu</span>
        <h1 style="font-size:2rem">{{ collect($data['utama'])->pluck('nama')->implode(' · ') }}</h1>
        <div class="grid grid-3" style="margin-top:20px">
            @foreach ($data['utama'] as $i => $k)
                <div class="kartu">
                    <div style="font-size:2rem">{{ $k['ikon'] }}</div>
                    <div class="pil pil-emas">#{{ $i + 1 }} · {{ $k['persen'] }}%</div>
                    <h3 style="margin-top:10px">{{ $k['nama'] }}</h3>
                    <p class="muted kecil">{{ $k['deskripsi'] }}</p>
                </div>
            @endforeach
        </div>
        <div class="kartu-polos" style="margin-top:20px">
            <h3>Peta 10 kekuatanmu</h3>
            @foreach ($data['daftar'] as $i => $k)
                <div class="dimensi">
                    <div class="dimensi-atas"><span class="{{ $i < 3 ? 'aktif' : 'pasif' }}">{{ $k['ikon'] }} {{ $k['nama'] }}</span><span class="pasif">{{ $sesi->laporanTerbuka() || $i < 3 ? $k['persen'].'%' : '🔒' }}</span></div>
                    <div class="batang batang-area {{ $i < 3 ? 'kuat' : '' }}"><i style="width: {{ $sesi->laporanTerbuka() || $i < 3 ? $k['persen'] : 0 }}%"></i></div>
                </div>
            @endforeach
        </div>
    </div>
</section>
