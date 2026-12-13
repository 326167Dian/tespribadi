<?php

namespace App\Http\Controllers;

use App\Models\ModulTes;
use App\Models\SesiTes;
use App\Services\Laporan;
use Illuminate\Http\Request;

class HasilController extends Controller
{
    public function show(SesiTes $sesi, Laporan $laporan)
    {
        $sesi->load('modul');

        return view('hasil.show', [
            'sesi' => $sesi,
            'data' => $laporan->data($sesi),
            'modulLain' => ModulTes::where('aktif', true)->where('id', '!=', $sesi->modul_tes_id)->orderBy('urutan')->get(),
        ]);
    }

    public function laporan(Request $request, SesiTes $sesi, Laporan $laporan)
    {
        $sesi->load('modul');
        $admin = $request->user()?->is_admin;

        if (! $sesi->laporanTerbuka() && ! $admin) {
            return redirect()->route('hasil.show', $sesi)->with('info', 'Laporan lengkap terbuka setelah pembayaran berhasil.');
        }

        // Setelah lunas, pembeli wajib membuat akun (atau masuk) agar laporan bisa dibuka lagi kapan saja.
        if (! $sesi->user_id && ! $admin) {
            if ($request->user()) {
                $sesi->forceFill(['user_id' => $request->user()->id])->save();
            } else {
                return redirect()->route('akun.buat', $sesi);
            }
        }

        return view('laporan.show', ['sesi' => $sesi, 'data' => $laporan->data($sesi)]);
    }
}
