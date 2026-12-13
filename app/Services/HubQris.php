<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Klien API cabang ke hub QRIS GDC Pay (mysifacenter.my.id, project "jasa").
 * GDC hanya mengizinkan satu URL callback per partner, jadi QR dibuat & dicek lewat hub,
 * dan hub meneruskan notifikasi pembayaran ke /webhooks/hub-qris/notification aplikasi ini.
 * Pola sama dengan HubQrisService di project ecommerce (Apotek Berlian).
 */
class HubQris
{
    public function aktif(): bool
    {
        return filled(config('hubqris.api_key')) && filled(config('hubqris.base_url'));
    }

    public function minimal(): int
    {
        return (int) config('hubqris.min_amount', 10000);
    }

    /** @return array{reference_no:string, qr_content:string, expires_at:string} */
    public function generateQr(string $referenceNo, int $amount): array
    {
        $response = $this->client()->post('/api/branch/qris/generate', [
            'branch_reference_no' => $referenceNo,
            'amount' => $amount,
        ]);

        if ($response->failed() || blank($response->json('qr_content'))) {
            throw new RuntimeException('Gagal membuat QR lewat hub: '.$response->status().' '.$response->body());
        }

        return $response->json();
    }

    /** @return string pending | paid | failed | expired */
    public function status(string $referenceNo): string
    {
        $response = $this->client()->get('/api/branch/qris/'.rawurlencode($referenceNo).'/status');

        if ($response->failed()) {
            throw new RuntimeException('Gagal mengecek status QR lewat hub: '.$response->status().' '.$response->body());
        }

        return (string) $response->json('status');
    }

    /** Cocokkan header X-Branch-Key pada notifikasi yang diteruskan hub. */
    public function kunciValid(?string $kunci): bool
    {
        return filled($kunci) && filled(config('hubqris.api_key')) && hash_equals((string) config('hubqris.api_key'), (string) $kunci);
    }

    private function client(): PendingRequest
    {
        if (! $this->aktif()) {
            throw new RuntimeException('Kredensial hub QRIS belum diisi.');
        }

        return Http::baseUrl(rtrim((string) config('hubqris.base_url'), '/'))
            ->withHeaders(['X-Branch-Key' => config('hubqris.api_key')])
            ->acceptJson()
            ->timeout(15);
    }
}
