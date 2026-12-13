<?php

namespace App\Services;

use App\Models\Pengaturan;

/**
 * Menentukan metode pembayaran yang aktif berdasarkan pengaturan admin.
 * Mode: nonaktif | gdc | qris | keduanya
 */
class MetodeBayar
{
    public const MODE = [
        'nonaktif' => 'Nonaktif (laporan tidak bisa dibeli)',
        'gdc' => 'GDC Pay saja (QRIS otomatis)',
        'qris' => 'QRIS manual saja (verifikasi admin)',
        'keduanya' => 'GDC Pay + QRIS manual (pembeli memilih)',
    ];

    public function __construct(private HubQris $hub) {}

    public function mode(): string
    {
        return Pengaturan::ambil('pembayaran_mode', 'gdc');
    }

    public function gdcAktif(): bool
    {
        return in_array($this->mode(), ['gdc', 'keduanya'], true) && $this->hub->aktif();
    }

    public function qrisAktif(): bool
    {
        return in_array($this->mode(), ['qris', 'keduanya'], true) && filled(Pengaturan::ambil('qris_gambar'));
    }

    /** @return list<string> */
    public function tersedia(): array
    {
        return array_values(array_filter([
            $this->gdcAktif() ? 'gdc' : null,
            $this->qrisAktif() ? 'qris' : null,
        ]));
    }

    public function qris(): array
    {
        return [
            'gambar' => Pengaturan::ambil('qris_gambar'),
            'nama' => Pengaturan::ambil('qris_nama', config('app.name')),
            'instruksi' => Pengaturan::ambil('qris_instruksi'),
            'wa' => Pengaturan::ambil('wa_konfirmasi'),
        ];
    }
}
