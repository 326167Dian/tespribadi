<?php

namespace App\Models;

use App\Data\Area;
use App\Data\Huruf;
use App\Data\Kekuatan;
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

    /** Apakah modul ini pakai mekanisme kutub (dua huruf berlawanan), bukan skor per-area. */
    public function pakaiKutub(): bool
    {
        return $this->kode === 'kepribadian';
    }

    /** Pilihan dimensi/area yang sah untuk butir pertanyaan modul ini, dipakai untuk form admin. */
    public function opsiDimensi(): array
    {
        if ($this->kode === 'kepribadian') {
            $hasil = [];
            foreach (Huruf::DIMENSI as $kode => $info) {
                $hasil[$kode] = "{$info['judul']} ({$kode}: {$info['kiri']}/{$info['kanan']})";
            }

            return $hasil;
        }

        if ($this->kode === 'kekuatan') {
            return array_map(fn ($d) => $d['nama'], Kekuatan::DATA);
        }

        return array_map(fn ($d) => $d['nama'], Area::untukModul($this->kode));
    }

    /** Peta dimensi => [kutub kiri, kutub kanan] untuk modul kepribadian, dipakai JS form admin. */
    public function petaKutub(): array
    {
        $peta = [];
        foreach (Huruf::DIMENSI as $kode => $info) {
            $peta[$kode] = [$info['kiri'], $info['kanan']];
        }

        return $peta;
    }
}
