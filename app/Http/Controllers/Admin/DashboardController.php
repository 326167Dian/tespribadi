<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModulTes;
use App\Models\Order;
use App\Models\SesiTes;
use App\Services\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $tipeTeratas = SesiTes::whereHas('modul', fn ($q) => $q->where('kode', 'kepribadian'))
            ->selectRaw('hasil_kode, count(*) as jumlah')
            ->groupBy('hasil_kode')->orderByDesc('jumlah')->limit(5)->get();

        return view('admin.dashboard', [
            'totalSesi' => SesiTes::count(),
            'sesiHariIni' => SesiTes::whereDate('created_at', today())->count(),
            'orderLunas' => Order::where('status', Order::LUNAS)->count(),
            'pendapatan' => (int) Order::where('status', Order::LUNAS)->sum('jumlah'),
            'pendapatanBulanIni' => (int) Order::where('status', Order::LUNAS)->where('dibayar_at', '>=', now()->startOfMonth())->sum('jumlah'),
            'konversi' => SesiTes::count() ? round(Order::where('status', Order::LUNAS)->count() / SesiTes::count() * 100, 1) : 0,
            'perModul' => ModulTes::withCount(['sesi', 'sesi as terbuka_count' => fn ($q) => $q->whereNotNull('laporan_terbuka_at')])->orderBy('urutan')->get(),
            'tipeTeratas' => $tipeTeratas,
            'orderTerbaru' => Order::with('sesi.modul')->latest()->limit(8)->get(),
            'menungguVerifikasi' => Order::where('status', Order::PENDING)->whereNotNull('bukti_bayar')->count(),
        ]);
    }

    public function hasil(Request $request)
    {
        $sesi = SesiTes::with(['modul', 'user'])
            ->when($request->q, fn ($q, $cari) => $q->where(fn ($w) => $w->where('nama', 'like', "%{$cari}%")->orWhere('email', 'like', "%{$cari}%")))
            ->when($request->modul, fn ($q, $m) => $q->where('modul_tes_id', $m))
            ->latest()->paginate(25)->withQueryString();

        return view('admin.hasil', ['sesi' => $sesi, 'modul' => ModulTes::orderBy('urutan')->get()]);
    }

    public function order(Request $request)
    {
        $order = Order::with('sesi.modul')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $cari) => $q->where(fn ($w) => $w->where('order_id', 'like', "%{$cari}%")->orWhere('email', 'like', "%{$cari}%")->orWhere('nama', 'like', "%{$cari}%")))
            ->when($request->verifikasi, fn ($q) => $q->where('status', Order::PENDING)->whereNotNull('bukti_bayar'))
            ->latest()->paginate(25)->withQueryString();

        return view('admin.order', compact('order'));
    }

    public function tandaiLunas(Request $request, Order $order, Pembayaran $pembayaran)
    {
        $request->validate(['catatan' => ['nullable', 'string', 'max:255']]);
        $pembayaran->bukaLaporan($order, 'Ditandai lunas manual oleh '.$request->user()->name.($request->catatan ? ': '.$request->catatan : ''));

        return back()->with('sukses', "Order {$order->order_id} ditandai lunas dan laporan dibuka.");
    }

    public function bukti(Order $order)
    {
        abort_unless($order->bukti_bayar && Storage::disk('local')->exists($order->bukti_bayar), 404);

        return Storage::disk('local')->response($order->bukti_bayar);
    }

    public function modul()
    {
        return view('admin.modul', ['modul' => ModulTes::withCount('pertanyaan')->orderBy('urutan')->get()]);
    }

    public function updateModul(Request $request, ModulTes $modulTes)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'integer', 'min:0', 'max:10000000'],
            'durasi_menit' => ['required', 'integer', 'min:1', 'max:120'],
        ]);
        $minimal = (int) config('hubqris.min_amount', 10000);
        if ($data['harga'] > 0 && $data['harga'] < $minimal) {
            return back()->withErrors(['harga' => 'Harga minimal untuk QRIS adalah Rp '.number_format($minimal, 0, ',', '.').' (atau 0 untuk gratis).'])->withInput();
        }
        $data['aktif'] = $request->boolean('aktif');
        $modulTes->update($data);

        return back()->with('sukses', "Modul {$modulTes->nama} diperbarui.");
    }
}
