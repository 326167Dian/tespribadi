<?php

namespace App\Http\Controllers;

use App\Data\Huruf;
use App\Data\Tipe;
use App\Models\ModulTes;
use Illuminate\Support\Str;

class BerandaController extends Controller
{
    public function index()
    {
        return view('beranda', [
            'modul' => ModulTes::where('aktif', true)->withCount('pertanyaan')->orderBy('urutan')->get(),
            'tipe' => Tipe::DATA,
        ]);
    }

    public function tipe(string $kode)
    {
        $kode = Str::upper($kode);
        $tipe = Tipe::get($kode);

        return view('tipe', [
            'tipe' => $tipe,
            'kelompok' => Tipe::kelompok($kode),
            'huruf' => array_map(fn ($h) => Huruf::get($h) + ['huruf' => $h], str_split($kode)),
            'modul' => ModulTes::where('kode', 'kepribadian')->first(),
        ]);
    }

    public function privasi()
    {
        return view('halaman.privasi');
    }

    public function syarat()
    {
        return view('halaman.syarat');
    }
}
