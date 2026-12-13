<?php

namespace App\Services;

use App\Data\Area;
use App\Data\Huruf;
use App\Data\Kekuatan;
use App\Data\Tipe;
use App\Models\SesiTes;

/**
 * Menyiapkan data tampilan hasil singkat & laporan lengkap.
 */
class Laporan
{
    public function data(SesiTes $sesi): array
    {
        $kode = $sesi->modul->kode;

        return match ($kode) {
            'kepribadian' => $this->kepribadian($sesi),
            'kekuatan' => $this->kekuatan($sesi),
            default => $this->area($sesi, $kode),
        };
    }

    private function kepribadian(SesiTes $sesi): array
    {
        $tipe = Tipe::get($sesi->hasil_kode);
        $dimensi = [];
        foreach (Huruf::DIMENSI as $d => $info) {
            $skor = $sesi->skor[$d];
            $dominan = $sesi->hasil_kode[array_search($d, array_keys(Huruf::DIMENSI))];
            $dimensi[$d] = [
                'judul' => $info['judul'],
                'kiri' => $info['kiri'], 'kanan' => $info['kanan'],
                'persen_kiri' => $skor[$info['kiri']], 'persen_kanan' => $skor[$info['kanan']],
                'dominan' => $dominan,
                'persen' => $skor[$dominan],
                'huruf' => Huruf::get($dominan),
                'nama_kiri' => Huruf::get($info['kiri'])['nama'],
                'nama_kanan' => Huruf::get($info['kanan'])['nama'],
            ];
        }
        $h = fn (int $i) => Huruf::get($sesi->hasil_kode[$i]);

        return [
            'tipe' => $tipe,
            'kelompok' => Tipe::kelompok($sesi->hasil_kode),
            'dimensi' => $dimensi,
            'huruf' => ['ei' => $h(0), 'sn' => $h(1), 'tf' => $h(2), 'jp' => $h(3)],
            'kecocokan' => Tipe::kecocokan($sesi->hasil_kode),
        ];
    }

    private function kekuatan(SesiTes $sesi): array
    {
        $daftar = [];
        foreach ($sesi->skor as $k => $persen) {
            $daftar[] = Kekuatan::get($k) + ['persen' => $persen];
        }

        return [
            'daftar' => $daftar,
            'utama' => array_slice($daftar, 0, 3),
            'berkembang' => array_slice($daftar, -2),
        ];
    }

    private function area(SesiTes $sesi, string $kodeModul): array
    {
        $sumber = Area::untukModul($kodeModul);
        $daftar = [];
        foreach ($sesi->skor as $k => $persen) {
            $level = Area::level($persen);
            $daftar[] = $sumber[$k] + ['kode' => $k, 'persen' => $persen, 'level' => $level, 'label' => Area::labelLevel($level), 'saran' => $sumber[$k][$level]];
        }
        $rendahKeTinggi = array_reverse($daftar);

        return [
            'daftar' => $daftar,
            'terkuat' => $daftar[0],
            'fokus' => array_slice($rendahKeTinggi, 0, 2),
            'rata' => (int) round(collect($daftar)->avg('persen')),
        ];
    }
}
