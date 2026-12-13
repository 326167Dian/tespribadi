@extends('layouts.admin')
@section('judul', ($pertanyaan->exists ? 'Ubah Soal' : 'Tambah Soal').': '.$modul->nama)
@section('isi')
@php $opsiDimensi = $modul->opsiDimensi(); @endphp
<a href="{{ route('admin.modul.pertanyaan.index', $modul) }}" class="kecil">&larr; Daftar soal</a>
<form method="POST" action="{{ $pertanyaan->exists ? route('admin.modul.pertanyaan.update', [$modul, $pertanyaan]) : route('admin.modul.pertanyaan.store', $modul) }}" class="kartu-polos" style="max-width:640px; margin-top:14px">
    @csrf
    @if ($pertanyaan->exists) @method('PUT') @endif

    <div class="isian">
        <label for="teks">Teks pernyataan</label>
        <textarea id="teks" name="teks" rows="3" required maxlength="500">{{ old('teks', $pertanyaan->teks) }}</textarea>
    </div>

    <div class="grid grid-2" style="gap:12px">
        <div class="isian">
            <label for="dimensi">Dimensi/Area</label>
            <select id="dimensi" name="dimensi" required @if ($modul->pakaiKutub()) data-peta-kutub="{{ json_encode($modul->petaKutub()) }}" onchange="perbaruiKutub()" @endif>
                <option value="">Pilih...</option>
                @foreach ($opsiDimensi as $k => $label)
                    <option value="{{ $k }}" @selected(old('dimensi', $pertanyaan->dimensi) === $k)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="isian"><label for="urutan">Urutan</label><input type="number" id="urutan" name="urutan" min="1" max="9999" value="{{ old('urutan', $pertanyaan->urutan) }}" required></div>
    </div>

    @if ($modul->pakaiKutub())
        <div class="isian">
            <label for="kutub">Kutub yang didukung bila "Setuju"</label>
            <select id="kutub" name="kutub" required></select>
        </div>
    @else
        <label class="centang" style="margin-bottom:14px; color:var(--teks)">
            <input type="checkbox" name="terbalik" value="1" @checked(old('terbalik', $pertanyaan->terbalik))>
            Pernyataan terbalik (skor tinggi = tidak setuju)
        </label>
    @endif

    <label class="centang" style="margin-bottom:16px; color:var(--teks)">
        <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $pertanyaan->aktif ?? true))>
        Aktif (tampil di tes)
    </label>

    <div style="display:flex; gap:10px">
        <button class="tombol tombol-utama tombol-kecil">{{ $pertanyaan->exists ? 'Simpan perubahan' : 'Tambah soal' }}</button>
        <a href="{{ route('admin.modul.pertanyaan.index', $modul) }}" class="tombol tombol-garis tombol-kecil">Batal</a>
    </div>
</form>

@if ($modul->pakaiKutub())
<script>
var kutubAwal = @json(old('kutub', $pertanyaan->kutub));
function perbaruiKutub() {
    var dimensiSel = document.getElementById('dimensi');
    var kutubSel = document.getElementById('kutub');
    var peta = JSON.parse(dimensiSel.dataset.petaKutub || '{}');
    var pasangan = peta[dimensiSel.value] || [];
    kutubSel.innerHTML = '';
    pasangan.forEach(function (huruf) {
        var opt = document.createElement('option');
        opt.value = huruf;
        opt.textContent = huruf;
        if (huruf === kutubAwal) opt.selected = true;
        kutubSel.appendChild(opt);
    });
}
document.addEventListener('DOMContentLoaded', perbaruiKutub);
</script>
@endif
@endsection
