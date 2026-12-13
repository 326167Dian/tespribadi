@php $t = $data['tipe']; $warna = $data['kelompok']['warna']; @endphp
<section class="hasil-kepala">
    <div class="wadah-sempit">
        <span class="label-seksi">Tipe kepribadianmu · {{ $data['kelompok']['nama'] }}</span>
        <div class="tipe-besar" style="color: {{ $warna }}">{{ $t['kode'] }}</div>
        <h1 style="font-size:1.9rem">{{ $t['nama'] }}</h1>
        <p class="muted" style="font-size:1.1rem">{{ $t['tagline'] }}</p>
        <div class="kartu" style="margin-top:20px">
            <p>{{ $t['ringkasan'] }}</p>
            @foreach ($data['dimensi'] as $d)
                @include('partials.batang-dimensi', ['d' => $d])
            @endforeach
        </div>
        <div class="grid grid-2" style="margin-top:20px">
            <div class="kartu-polos"><h3>Kekuatanmu</h3><ul class="daftar-cek">@foreach (array_slice($t['kekuatan'], 0, 3) as $k)<li>{{ $k }}</li>@endforeach</ul></div>
            <div class="kartu-polos"><h3>Perlu diwaspadai</h3><ul class="daftar-cek waspada">@foreach (array_slice($t['titik_buta'], 0, 3) as $k)<li>{{ $k }}</li>@endforeach</ul></div>
        </div>
        @unless ($sesi->laporanTerbuka())
            <div class="kartu-polos kunci" style="margin-top:20px">
                <div class="kabur"><h3>Karier yang cocok untukmu</h3><p>{{ $t['lingkungan'] }}</p><p>{{ implode(' · ', $t['karier']) }}</p></div>
                <div class="lapis"><a href="#beli" class="tombol tombol-utama tombol-kecil">🔒 Buka di laporan lengkap</a></div>
            </div>
        @endunless
    </div>
</section>
