{{-- $d: data satu dimensi dari Laporan::kepribadian --}}
@php $kiriMenang = $d['dominan'] === $d['kiri']; @endphp
<div class="dimensi">
    <div class="dimensi-atas">
        <span class="{{ $kiriMenang ? 'aktif' : 'pasif' }}">{{ $d['persen_kiri'] }}% {{ $d['nama_kiri'] }} ({{ $d['kiri'] }})</span>
        <span class="{{ $kiriMenang ? 'pasif' : 'aktif' }}">{{ $d['nama_kanan'] }} ({{ $d['kanan'] }}) {{ $d['persen_kanan'] }}%</span>
    </div>
    <div class="batang"><i class="{{ $kiriMenang ? 'kiri' : 'kanan' }}" style="width: {{ $d['persen'] }}%"></i></div>
</div>
