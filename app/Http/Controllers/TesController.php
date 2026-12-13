<?php

namespace App\Http\Controllers;

use App\Models\ModulTes;
use App\Models\SesiTes;
use App\Services\Penilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TesController extends Controller
{
    public function show(ModulTes $modul)
    {
        abort_unless($modul->aktif, 404);

        $pertanyaan = $modul->pertanyaan()->where('aktif', true)->get(['id', 'teks']);

        return view('tes.show', compact('modul', 'pertanyaan'));
    }

    public function simpan(Request $request, ModulTes $modul, Penilaian $penilaian)
    {
        abort_unless($modul->aktif, 404);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'jawaban' => ['required', 'array'],
            'jawaban.*' => ['required', 'integer', 'between:1,5'],
            'setuju' => ['accepted'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'setuju.accepted' => 'Centang persetujuan terlebih dahulu.',
        ]);

        $pertanyaan = $modul->pertanyaan()->where('aktif', true)->get();
        $jawaban = [];
        foreach ($pertanyaan as $p) {
            if (! isset($data['jawaban'][$p->id])) {
                throw ValidationException::withMessages(['jawaban' => 'Masih ada pernyataan yang belum dijawab.']);
            }
            $jawaban[$p->id] = (int) $data['jawaban'][$p->id];
        }

        $hasil = $penilaian->hitung($modul, $pertanyaan, $jawaban);

        $sesi = SesiTes::create([
            'uuid' => (string) Str::uuid(),
            'modul_tes_id' => $modul->id,
            'user_id' => $request->user() && ! $request->user()->is_admin ? $request->user()->id : null,
            'nama' => strip_tags($data['nama']),
            'email' => Str::lower($data['email']),
            'jawaban' => $jawaban,
            'skor' => $hasil['skor'],
            'hasil_kode' => $hasil['kode'],
            'ip_address' => $request->ip(),
            'laporan_terbuka_at' => $modul->harga === 0 ? now() : null,
        ]);

        return redirect()->route('hasil.show', $sesi)->with('baru', true);
    }
}
