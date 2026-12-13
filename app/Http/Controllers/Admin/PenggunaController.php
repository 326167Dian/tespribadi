<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Kelola akun admin (pemilik & petugas). Seluruh rute dilindungi middleware 'pemilik'.
 */
class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $admin = User::where('is_admin', true)
            ->when($request->q, fn ($q, $cari) => $q->where(fn ($w) => $w->where('name', 'like', "%{$cari}%")->orWhere('username', 'like', "%{$cari}%")->orWhere('email', 'like', "%{$cari}%")))
            ->when($request->peran, fn ($q, $p) => $q->where('peran', $p))
            ->orderByRaw("case when peran = 'pemilik' then 0 else 1 end")->orderBy('name')
            ->paginate(25)->withQueryString();

        return view('admin.pengguna.index', ['admin' => $admin]);
    }

    public function create()
    {
        return view('admin.pengguna.form', ['pengguna' => new User(['peran' => User::PETUGAS, 'aktif' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'] ?? null,
            'password' => $data['password'],
            'is_admin' => true,
            'peran' => $data['peran'],
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()->route('admin.pengguna.index')->with('sukses', "Akun {$data['name']} ({$data['peran']}) berhasil dibuat.");
    }

    public function edit(User $pengguna)
    {
        abort_unless($pengguna->is_admin, 404);

        return view('admin.pengguna.form', compact('pengguna'));
    }

    public function update(Request $request, User $pengguna)
    {
        abort_unless($pengguna->is_admin, 404);
        $data = $this->validasi($request, $pengguna);
        $aktif = $request->boolean('aktif');
        $diriSendiri = $pengguna->is($request->user());

        // Cegah terkunci: tidak boleh menurunkan/menonaktifkan diri sendiri atau pemilik aktif terakhir.
        if ($diriSendiri && ($data['peran'] !== User::PEMILIK || ! $aktif)) {
            return back()->withInput()->with('error', 'Anda tidak bisa mengubah peran atau menonaktifkan akun sendiri.');
        }
        if ($pengguna->pemilik() && $pengguna->aktif && ($data['peran'] !== User::PEMILIK || ! $aktif) && $this->jumlahPemilikAktif() <= 1) {
            return back()->withInput()->with('error', 'Minimal harus ada satu pemilik yang aktif.');
        }

        $pengguna->fill([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'] ?? null,
            'peran' => $data['peran'],
            'aktif' => $aktif,
        ]);
        if (! empty($data['password'])) {
            $pengguna->password = $data['password'];
        }
        $pengguna->save();

        return redirect()->route('admin.pengguna.index')->with('sukses', "Akun {$pengguna->name} diperbarui.");
    }

    public function destroy(Request $request, User $pengguna)
    {
        abort_unless($pengguna->is_admin, 404);

        if ($pengguna->is($request->user())) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }
        if ($pengguna->pemilik() && $pengguna->aktif && $this->jumlahPemilikAktif() <= 1) {
            return back()->with('error', 'Pemilik aktif terakhir tidak bisa dihapus.');
        }

        $nama = $pengguna->name;
        $pengguna->delete();

        return redirect()->route('admin.pengguna.index')->with('sukses', "Akun {$nama} dihapus.");
    }

    private function jumlahPemilikAktif(): int
    {
        return User::where('is_admin', true)->where('peran', User::PEMILIK)->where('aktif', true)->count();
    }

    private function validasi(Request $request, ?User $pengguna = null): array
    {
        $request->merge([
            'username' => Str::lower(trim((string) $request->username)),
            'email' => Str::lower(trim((string) $request->email)),
        ]);

        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'alpha_dash', 'min:3', 'max:30', Rule::unique('users', 'username')->ignore($pengguna?->id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($pengguna?->id)],
            'no_hp' => ['nullable', 'regex:/^(\+?62|0)[0-9]{8,13}$/'],
            'peran' => ['required', Rule::in(array_keys(User::PERAN))],
            'password' => [$pengguna ? 'nullable' : 'required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan garis bawah.',
            'username.unique' => 'Username sudah dipakai.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'no_hp.regex' => 'Nomor HP hanya angka, contoh 081234567890.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);
    }
}
