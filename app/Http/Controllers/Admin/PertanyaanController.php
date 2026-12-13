<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModulTes;
use App\Models\Pertanyaan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Kelola butir pertanyaan (soal) tiap modul tes dari panel admin.
 */
class PertanyaanController extends Controller
{
    public function index(ModulTes $modul)
    {
        return view('admin.pertanyaan.index', [
            'modul' => $modul,
            'pertanyaan' => $modul->pertanyaan()->get(),
        ]);
    }

    public function create(ModulTes $modul)
    {
        $urutan = (int) $modul->pertanyaan()->max('urutan') + 1;

        return view('admin.pertanyaan.form', [
            'modul' => $modul,
            'pertanyaan' => new Pertanyaan(['urutan' => $urutan, 'aktif' => true]),
        ]);
    }

    public function store(Request $request, ModulTes $modul)
    {
        $data = $this->validasi($request, $modul);
        $modul->pertanyaan()->create($data);

        return redirect()->route('admin.modul.pertanyaan.index', $modul)->with('sukses', 'Soal baru ditambahkan.');
    }

    public function edit(ModulTes $modul, Pertanyaan $pertanyaan)
    {
        $this->pastikanMilikModul($modul, $pertanyaan);

        return view('admin.pertanyaan.form', compact('modul', 'pertanyaan'));
    }

    public function update(Request $request, ModulTes $modul, Pertanyaan $pertanyaan)
    {
        $this->pastikanMilikModul($modul, $pertanyaan);
        $data = $this->validasi($request, $modul);
        $pertanyaan->update($data);

        return redirect()->route('admin.modul.pertanyaan.index', $modul)->with('sukses', 'Soal diperbarui.');
    }

    public function destroy(ModulTes $modul, Pertanyaan $pertanyaan)
    {
        $this->pastikanMilikModul($modul, $pertanyaan);
        $pertanyaan->delete();

        return back()->with('sukses', 'Soal dihapus.');
    }

    public function naik(ModulTes $modul, Pertanyaan $pertanyaan)
    {
        $this->pastikanMilikModul($modul, $pertanyaan);
        $tetangga = $modul->pertanyaan()->where('urutan', '<', $pertanyaan->urutan)->orderByDesc('urutan')->first();
        $this->tukarUrutan($pertanyaan, $tetangga);

        return back();
    }

    public function turun(ModulTes $modul, Pertanyaan $pertanyaan)
    {
        $this->pastikanMilikModul($modul, $pertanyaan);
        $tetangga = $modul->pertanyaan()->where('urutan', '>', $pertanyaan->urutan)->orderBy('urutan')->first();
        $this->tukarUrutan($pertanyaan, $tetangga);

        return back();
    }

    private function tukarUrutan(Pertanyaan $a, ?Pertanyaan $b): void
    {
        if (! $b) {
            return;
        }
        [$urutanA, $urutanB] = [$a->urutan, $b->urutan];
        $a->update(['urutan' => $urutanB]);
        $b->update(['urutan' => $urutanA]);
    }

    private function pastikanMilikModul(ModulTes $modul, Pertanyaan $pertanyaan): void
    {
        abort_unless($pertanyaan->modul_tes_id === $modul->id, 404);
    }

    private function validasi(Request $request, ModulTes $modul): array
    {
        $data = $request->validate([
            'teks' => ['required', 'string', 'max:500'],
            'dimensi' => ['required', Rule::in(array_keys($modul->opsiDimensi()))],
            'kutub' => ['nullable', 'string', 'max:5'],
            'urutan' => ['required', 'integer', 'min:1', 'max:9999'],
        ], [
            'teks.required' => 'Teks pernyataan wajib diisi.',
            'dimensi.required' => 'Dimensi/area wajib dipilih.',
            'dimensi.in' => 'Dimensi/area tidak dikenal untuk modul ini.',
        ]);

        if ($modul->pakaiKutub()) {
            $pasangan = $modul->petaKutub()[$data['dimensi']];
            $request->validate(['kutub' => ['required', Rule::in($pasangan)]], [
                'kutub.required' => 'Kutub wajib dipilih.',
                'kutub.in' => 'Kutub tidak sesuai dengan dimensi yang dipilih.',
            ]);
            $data['terbalik'] = false;
        } else {
            $data['kutub'] = null;
            $data['terbalik'] = $request->boolean('terbalik');
        }

        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}
