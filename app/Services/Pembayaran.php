<?php

namespace App\Services;

use App\Mail\LaporanSiap;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class Pembayaran
{
    public function __construct(private HubQris $hub) {}

    /** Buat order baru dengan QRIS dinamis GDC (lewat hub). Mengembalikan null bila gagal. */
    public function buatOrderGdc(\App\Models\SesiTes $sesi): ?Order
    {
        $order = $sesi->orders()->create([
            'order_id' => self::orderIdBaru(),
            'nama' => $sesi->nama,
            'email' => $sesi->email,
            'jumlah' => $sesi->modul->harga,
            'status' => Order::PENDING,
            'metode_bayar' => 'gdc_qris',
            'external_id' => (string) Str::uuid(), // branch_reference_no di hub
            'kedaluwarsa_at' => now()->addMinutes((int) config('hubqris.qr_expiry_minutes', 15)),
        ]);

        try {
            $hasil = $this->hub->generateQr($order->external_id, $order->jumlah);
        } catch (Throwable $e) {
            Log::error('hubqris.generate_gagal', ['order' => $order->order_id, 'error' => $e->getMessage()]);
            $order->update(['status' => Order::GAGAL, 'catatan' => 'Gagal membuat QRIS lewat hub']);

            return null;
        }

        $order->update([
            'qr_content' => $hasil['qr_content'],
            'kedaluwarsa_at' => isset($hasil['expires_at']) ? \Illuminate\Support\Carbon::parse($hasil['expires_at'])->setTimezone(config('app.timezone')) : $order->kedaluwarsa_at,
        ]);

        return $order;
    }

    /** Tandai kedaluwarsa bila masa berlaku QR habis. */
    public function cekKedaluwarsa(Order $order): void
    {
        if ($order->gdc() && $order->status === Order::PENDING && $order->kedaluwarsa_at?->isPast()) {
            $order->update(['status' => Order::KEDALUWARSA]);
        }
    }

    /**
     * Tanyakan status ke hub lalu terapkan ke order. Hub sudah mencocokkan nominal dengan GDC.
     * Dipakai polling halaman bayar maupun notifikasi dari hub.
     */
    public function sinkronGdc(Order $order): Order
    {
        if (! $order->gdc() || $order->status !== Order::PENDING) {
            return $order;
        }

        try {
            $status = $this->hub->status((string) $order->external_id);
        } catch (Throwable $e) {
            Log::warning('hubqris.status_gagal', ['order' => $order->order_id, 'error' => $e->getMessage()]);
            $order->update(['dicek_at' => now()]);

            return $order;
        }

        $order->fill(['dicek_at' => now(), 'data_notifikasi' => ['status_hub' => $status, 'dicek' => now()->toIso8601String()]]);

        match ($status) {
            'paid' => null,
            'failed' => $order->status = Order::GAGAL,
            'expired' => $order->status = Order::KEDALUWARSA,
            default => null,
        };
        $order->save();

        if ($status === 'paid') {
            $this->bukaLaporan($order);

            return $order->refresh();
        }

        return $order;
    }

    public function bukaLaporan(Order $order, ?string $catatan = null): void
    {
        $sudahLunas = $order->status === Order::LUNAS && $order->sesi->laporanTerbuka();

        DB::transaction(function () use ($order, $catatan) {
            $order->forceFill([
                'status' => Order::LUNAS,
                'dibayar_at' => $order->dibayar_at ?? now(),
                'catatan' => $catatan ?? $order->catatan,
            ])->save();

            $sesi = $order->sesi;
            if (! $sesi->laporan_terbuka_at) {
                $sesi->forceFill(['laporan_terbuka_at' => now()])->save();
            }
        });

        if ($sudahLunas) {
            return; // jangan kirim email ganda
        }

        try {
            Mail::to($order->email)->send(new LaporanSiap($order->sesi->fresh()));
        } catch (Throwable $e) {
            Log::error('Gagal mengirim email laporan', ['order' => $order->order_id, 'error' => $e->getMessage()]);
        }
    }

    public static function orderIdBaru(): string
    {
        return 'ERM-'.now()->format('ymd').'-'.Str::upper(Str::random(8));
    }
}
