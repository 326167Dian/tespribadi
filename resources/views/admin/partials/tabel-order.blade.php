<div class="tabel-gulir">
<table class="tabel">
    <thead><tr><th>Order</th><th>Pelanggan</th><th>Modul</th><th>Jumlah</th><th>Status</th><th>Waktu</th><th></th></tr></thead>
    <tbody>
    @forelse ($order as $o)
        <tr>
            <td><strong>{{ $o->order_id }}</strong>@if ($o->metode_bayar)<div class="kecil muted">{{ $o->qrisManual() ? 'QRIS manual' : $o->metode_bayar }}</div>@endif
                @if ($o->bukti_bayar)<div><a href="{{ route('admin.order.bukti', $o) }}" target="_blank" class="kecil">📎 Lihat bukti bayar</a></div>@endif</td>
            <td>{{ $o->nama }}<div class="kecil muted">{{ $o->email }}</div></td>
            <td>{{ $o->sesi->modul->nama ?? '-' }}</td>
            <td>{{ $o->jumlahRupiah() }}</td>
            <td><span class="pil {{ $o->status === 'lunas' ? '' : ($o->status === 'pending' ? 'pil-emas' : 'pil-koral') }}">{{ $o->status === 'pending' && $o->bukti_bayar ? 'perlu verifikasi' : $o->status }}</span>@if ($o->catatan)<div class="kecil muted">{{ $o->catatan }}</div>@endif</td>
            <td class="kecil">{{ $o->created_at->format('d/m/Y H:i') }}@if ($o->dibayar_at)<div class="muted">Lunas {{ $o->dibayar_at->format('d/m H:i') }}</div>@endif</td>
            <td>
                @if ($o->status !== 'lunas')
                    <form method="POST" action="{{ route('admin.order.lunas', $o) }}" onsubmit="return confirm('Tandai order ini lunas dan buka laporannya?')">@csrf<button class="tombol tombol-garis tombol-kecil">Tandai lunas</button></form>
                @else
                    <a href="{{ route('laporan.show', $o->sesi) }}" target="_blank" class="kecil">Lihat laporan</a>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="muted">Belum ada order.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
