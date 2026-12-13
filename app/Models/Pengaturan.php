<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = ['kunci', 'nilai'];

    public static function ambil(string $kunci, ?string $default = null): ?string
    {
        $semua = Cache::remember('pengaturan.semua', 600, fn () => static::pluck('nilai', 'kunci')->all());

        return $semua[$kunci] ?? $default;
    }

    public static function simpan(string $kunci, ?string $nilai): void
    {
        static::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
        Cache::forget('pengaturan.semua');
    }
}
