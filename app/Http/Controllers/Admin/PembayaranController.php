<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Services\MetodeBayar;
use App\Services\HubQris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    public function edit(MetodeBayar $metode, HubQris $hub)
    {
        return view('admin.pembayaran', [
            'mode' => $metode->mode(),
            'pilihanMode' => MetodeBayar::MODE,
            'qris' => $metode->qris(),
            'hubSiap' => $hub->aktif(),
            'hubUrl' => config('hubqris.base_url'),
            'hubKode' => config('hubqris.branch_code'),
            'tersedia' => $metode->tersedia(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'pembayaran_mode' => ['required', Rule::in(array_keys(MetodeBayar::MODE))],
            'qris_gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'qris_nama' => ['nullable', 'string', 'max:150'],
            'qris_instruksi' => ['nullable', 'string', 'max:1000'],
            'wa_konfirmasi' => ['nullable', 'regex:/^[0-9+ ]{8,20}$/'],
        ], ['wa_konfirmasi.regex' => 'Nomor WhatsApp hanya boleh angka, contoh 6281234567890.']);

        if ($request->hasFile('qris_gambar')) {
            File::ensureDirectoryExists(public_path('uploads'));
            $nama = 'qris-'.Str::random(10).'.'.$request->file('qris_gambar')->extension();
            $request->file('qris_gambar')->move(public_path('uploads'), $nama);
            $lama = Pengaturan::ambil('qris_gambar');
            if ($lama && str_starts_with($lama, 'uploads/qris-')) {
                File::delete(public_path($lama));
            }
            Pengaturan::simpan('qris_gambar', 'uploads/'.$nama);
        }

        Pengaturan::simpan('pembayaran_mode', $data['pembayaran_mode']);
        Pengaturan::simpan('qris_nama', $data['qris_nama'] ?? null);
        Pengaturan::simpan('qris_instruksi', $data['qris_instruksi'] ?? null);
        Pengaturan::simpan('wa_konfirmasi', isset($data['wa_konfirmasi']) ? preg_replace('/\D/', '', $data['wa_konfirmasi']) : null);

        return back()->with('sukses', 'Pengaturan pembayaran disimpan.');
    }
}
