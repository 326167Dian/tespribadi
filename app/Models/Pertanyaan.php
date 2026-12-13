<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pertanyaan extends Model
{
    protected $table = 'pertanyaan';

    protected $fillable = ['modul_tes_id', 'urutan', 'teks', 'dimensi', 'kutub', 'terbalik', 'aktif'];

    protected function casts(): array
    {
        return ['terbalik' => 'boolean', 'aktif' => 'boolean'];
    }

    public function modul(): BelongsTo
    {
        return $this->belongsTo(ModulTes::class, 'modul_tes_id');
    }
}
