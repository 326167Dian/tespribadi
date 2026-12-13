<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModulTes extends Model
{
    protected $table = 'modul_tes';

    protected $fillable = ['kode', 'slug', 'nama', 'tagline', 'deskripsi', 'durasi_menit', 'harga', 'urutan', 'aktif'];

    protected function casts(): array
    {
        return ['aktif' => 'boolean', 'harga' => 'integer'];
    }

    public function pertanyaan(): HasMany
    {
        return $this->hasMany(Pertanyaan::class)->orderBy('urutan');
    }

    public function sesi(): HasMany
    {
        return $this->hasMany(SesiTes::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function hargaRupiah(): string
    {
        return 'Rp '.number_format($this->harga, 0, ',', '.');
    }
}
