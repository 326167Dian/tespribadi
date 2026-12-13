<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    public const PENDING = 'pending';
    public const LUNAS = 'lunas';
    public const GAGAL = 'gagal';
    public const KEDALUWARSA = 'kedaluwarsa';

    protected $fillable = [
        'order_id', 'sesi_tes_id', 'nama', 'email', 'jumlah', 'status', 'metode_bayar',
        'bukti_bayar', 'bukti_dikirim_at', 'external_id', 'gdc_reference_no', 'qr_content',
        'kedaluwarsa_at', 'dicek_at', 'dibayar_at', 'data_notifikasi', 'catatan',
    ];

    protected function casts(): array
    {
        return ['dibayar_at' => 'datetime', 'bukti_dikirim_at' => 'datetime', 'kedaluwarsa_at' => 'datetime', 'dicek_at' => 'datetime', 'data_notifikasi' => 'array', 'jumlah' => 'integer'];
    }

    public function sesi(): BelongsTo
    {
        return $this->belongsTo(SesiTes::class, 'sesi_tes_id');
    }

    public function qrisManual(): bool
    {
        return $this->metode_bayar === 'qris_manual';
    }

    public function gdc(): bool
    {
        return $this->metode_bayar === 'gdc_qris';
    }

    public function jumlahRupiah(): string
    {
        return 'Rp '.number_format($this->jumlah, 0, ',', '.');
    }
}
