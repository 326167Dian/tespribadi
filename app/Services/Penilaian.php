<?php

namespace App\Services;

use App\Data\Area;
use App\Data\Huruf;
use App\Data\Kekuatan;
use App\Models\ModulTes;
use Illuminate\Support\Collection;

/**
 * Menghitung skor dari jawaban (skala 1–5).
 */
class Penilaian
{
    /**
     * @param  Collection  $pertanyaan  koleksi App\Models\Pertanyaan
     * @param  array<int,int>  $jawaban  [pertanyaan_id => 1..5]
     * @return array{skor: array, kode: string}
     */
    public function hitung(ModulTes $modul, Collection $pertanyaan, array $jawaban): array
    {
        return $modul->kode === 'kepribadian'
            ? $this->kepribadian($pertanyaan, $jawaban)
            : $this->perArea($modul->kode, $pertanyaan, $jawaban);
    }

    private function kepribadian(Collection $pertanyaan, array $jawaban): array
    {
        $skor = [];
        $kode = '';

        foreach (Huruf::DIMENSI as $dim => $info) {
            $nilai = [];
            foreach ($pertanyaan->where('dimensi', $dim) as $p) {
                $v = (int) $jawaban[$p->id];
                $kearahKiri = ($v - 1) / 4;                          // 0..1, setuju = 1
                $nilai[] = $p->kutub === $info['kiri'] ? $kearahKiri : 1 - $kearahKiri;
            }
            $kiri = (int) round(array_sum($nilai) / max(count($nilai), 1) * 100);
            $kanan = 100 - $kiri;
            $skor[$dim] = [$info['kiri'] => $kiri, $info['kanan'] => $kanan];
            $kode .= $kiri >= $kanan ? $info['kiri'] : $info['kanan'];
        }

        return ['skor' => $skor, 'kode' => $kode];
    }

    private function perArea(string $kodeModul, Collection $pertanyaan, array $jawaban): array
    {
        $urutanArea = $kodeModul === 'kekuatan' ? array_keys(Kekuatan::DATA) : array_keys(Area::untukModul($kodeModul));
        $skor = [];

        foreach ($urutanArea as $area) {
            $nilai = [];
            foreach ($pertanyaan->where('dimensi', $area) as $p) {
                $v = ((int) $jawaban[$p->id] - 1) / 4;
                $nilai[] = $p->terbalik ? 1 - $v : $v;
            }
            if ($nilai) {
                $skor[$area] = (int) round(array_sum($nilai) / count($nilai) * 100);
            }
        }

        // Urutkan dari tertinggi; urutan asli menjadi penentu bila seri.
        $peringkat = $skor;
        uksort($peringkat, fn ($a, $b) => [$skor[$b], array_search($a, $urutanArea)] <=> [$skor[$a], array_search($b, $urutanArea)]);

        $teratas = array_slice(array_keys($peringkat), 0, $kodeModul === 'kekuatan' ? 3 : 1);

        return ['skor' => $peringkat, 'kode' => implode(',', $teratas)];
    }
}
