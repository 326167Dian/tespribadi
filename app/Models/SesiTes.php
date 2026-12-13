<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SesiTes extends Model
{
    protected $table = 'sesi_tes';

    protected $fillable = ['uuid', 'modul_tes_id', 'user_id', 'nama', 'email', 'jawaban', 'skor', 'hasil_kode', 'laporan_terbuka_at', 'ip_address'];

    protected function casts(): array
    {
        return [
            'jawaban' => 'array',
            'skor' => 'array',
            'laporan_terbuka_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function modul(): BelongsTo
    {
        return $this->belongsTo(ModulTes::class, 'modul_tes_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function laporanTerbuka(): bool
    {
        return $this->laporan_terbuka_at !== null;
    }

    public function namaDepan(): string
    {
        return explode(' ', trim($this->nama))[0];
    }
}
