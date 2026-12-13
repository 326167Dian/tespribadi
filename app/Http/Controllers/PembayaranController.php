<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\SesiTes;
use App\Services\HubQris;
use App\Services\MetodeBayar;
use App\Services\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PembayaranController extends Controller
{
    public function __construct(private Pembayaran $pembayaran, private MetodeBayar $metode) {}

    public function buat(Request $request, SesiTes $sesi)
    {
        $sesi->load('modul');

        if ($sesi->laporanTerbuka()) {
            return redirect()->route('laporan.show', $sesi);
        }

        if ($sesi->modul->harga === 0) {
            $sesi->forceFill(['laporan_terbuka_at' => now()])->save();

            return redirect()->route('laporan.show', $sesi);
        }

        $tersedia = $this->metode->tersedia();
        if (! $tersedia) {
            return back()->with('error', 'Pembayaran online belum diaktifkan. Silakan hubungi admin.');
        }

        $pilihan = $request->input('metode');
        if ($pilihan === null) {
            if (count($tersedia) > 1) {
                return view('bayar.pilih', ['sesi' => $sesi]);
            }
            $pilihan = $tersedia[0];
        }
        if (! in_array($pilihan, $tersedia, true)) {
            return back()->with('error', 'Metode pembayaran tidak tersedia.');
        }

        return $pilihan === 'qris' ? $this->bayarQrisManual($sesi) : $this->bayarGdc($sesi);
    }

    private function bayarGdc(SesiTes $sesi)
    {
        // Pakai ulang QR yang masih berlaku agar tidak membuat transaksi ganda.
        $order = $sesi->orders()
            ->where('metode_bayar', 'gdc_qris')
            ->where('status', Order::PENDING)
            ->where('jumlah', $sesi->modul->harga)
            ->where('kedaluwarsa_at', '>', now()->addMinute())
            ->whereNotNull('qr_content')
            ->latest()->first();

        $order ??= $this->pembayaran->buatOrderGdc($sesi);

        if (! $order) {
            return back()->with('error', 'Maaf, QRIS pembayaran gagal dibuat. Coba beberapa saat lagi'.($this->metode->qrisAktif() ? ' atau gunakan QRIS manual.' : '.'));
        }

        return redirect()->route('bayar.gdc', $order->order_id);
    }

    private function bayarQrisManual(SesiTes $sesi)
    {
        $order = $sesi->orders()
            ->where('status', Order::PENDING)
            ->where('metode_bayar', 'qris_manual')
            ->where('jumlah', $sesi->modul->harga)
            ->latest()->first();

        $order ??= $sesi->orders()->create([
            'order_id' => Pembayaran::orderIdBaru(),
            'nama' => $sesi->nama,
            'email' => $sesi->email,
            'jumlah' => $sesi->modul->harga,
            'status' => Order::PENDING,
            'metode_bayar' => 'qris_manual',
        ]);

        return redirect()->route('bayar.qris', $order->order_id);
    }

    /* ---------- GDC Pay ---------- */

    public function gdc(string $orderId)
    {
        $order = Order::with('sesi.modul')->where('order_id', $orderId)->where('metode_bayar', 'gdc_qris')->firstOrFail();
        $this->pembayaran->cekKedaluwarsa($order);

        if ($order->status === Order::LUNAS) {
            return redirect()->route('laporan.show', $order->sesi)->with('sukses', 'Pembayaran berhasil. Laporan lengkapmu sudah terbuka.');
        }

        return view('bayar.gdc', ['order' => $order, 'sesi' => $order->sesi]);
    }

    public function gdcStatus(string $orderId)
    {
        $order = Order::with('sesi')->where('order_id', $orderId)->where('metode_bayar', 'gdc_qris')->firstOrFail();
        $this->pembayaran->cekKedaluwarsa($order);

        // Batasi pengecekan ke GDC maksimal sekali per 3 detik per order.
        if ($order->status === Order::PENDING && (! $order->dicek_at || $order->dicek_at->diffInSeconds(now()) >= 3)) {
            $order = $this->pembayaran->sinkronGdc($order);
        }

        return response()->json([
            'status' => $order->status,
            'redirect' => $order->status === Order::LUNAS ? route('laporan.show', $order->sesi) : null,
        ]);
    }

    /**
     * Notifikasi yang DITERUSKAN hub (mysifacenter.my.id) -- bukan dari GDC langsung.
     * Diautentikasi dengan header X-Branch-Key, lalu status dikonfirmasi ulang ke hub.
     */
    public function hubNotifikasi(Request $request, HubQris $hub)
    {
        abort_unless($hub->kunciValid($request->header('X-Branch-Key')), 401);

        $order = Order::with('sesi')->where('metode_bayar', 'gdc_qris')
            ->where('external_id', (string) $request->input('reference_no'))
            ->first();
        abort_unless($order, 404);

        Log::info('hubqris.notifikasi', ['order' => $order->order_id, 'status' => $request->input('status')]);
        $this->pembayaran->sinkronGdc($order);

        return response()->json(['status' => 'ok']);
    }

    /* ---------- QRIS manual ---------- */

    public function qris(string $orderId)
    {
        $order = Order::with('sesi.modul')->where('order_id', $orderId)->where('metode_bayar', 'qris_manual')->firstOrFail();

        return view('bayar.qris', ['order' => $order, 'sesi' => $order->sesi, 'qris' => $this->metode->qris()]);
    }

    public function kirimBukti(Request $request, string $orderId)
    {
        $order = Order::where('order_id', $orderId)->where('metode_bayar', 'qris_manual')->firstOrFail();

        if ($order->status !== Order::PENDING) {
            return redirect()->route('bayar.qris', $orderId);
        }

        $request->validate([
            'bukti' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'bukti.required' => 'Pilih foto/tangkapan layar bukti pembayaran.',
            'bukti.image' => 'Bukti harus berupa gambar.',
            'bukti.max' => 'Ukuran gambar maksimal 4 MB.',
        ]);

        // Disimpan di disk privat; hanya admin yang bisa melihat.
        $path = $request->file('bukti')->store('bukti-bayar', 'local');
        $order->update(['bukti_bayar' => $path, 'bukti_dikirim_at' => now()]);

        return redirect()->route('bayar.qris', $orderId)->with('sukses', 'Bukti pembayaran terkirim. Laporan akan dibuka setelah diverifikasi admin.');
    }
}
