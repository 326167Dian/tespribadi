<?php

namespace App\Http\Controllers;

use App\Models\SesiTes;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as AturanPassword;

class AkunController extends Controller
{
    private const PESAN = [
        'username.required' => 'Username wajib diisi.',
        'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan garis bawah (tanpa spasi).',
        'username.unique' => 'Username sudah dipakai, coba yang lain.',
        'email.unique' => 'Email ini sudah punya akun. Silakan masuk.',
        'no_hp.required' => 'Nomor HP wajib diisi.',
        'no_hp.regex' => 'Nomor HP hanya angka, contoh 081234567890.',
        'password.confirmed' => 'Konfirmasi password tidak sama.',
        'password.min' => 'Password minimal 8 karakter.',
    ];

    /* ---------- Buat akun setelah pembayaran ---------- */

    public function buat(Request $request, SesiTes $sesi)
    {
        if ($r = $this->arahkanBilaTidakPerlu($request, $sesi)) {
            return $r;
        }

        return view('akun.buat', compact('sesi'));
    }

    public function simpan(Request $request, SesiTes $sesi)
    {
        if ($r = $this->arahkanBilaTidakPerlu($request, $sesi)) {
            return $r;
        }

        $data = $request->validate([
            'username' => ['required', 'alpha_dash', 'min:3', 'max:30', 'unique:users,username'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'no_hp' => ['required', 'regex:/^(\+?62|0)[0-9]{8,13}$/'],
            'password' => ['required', 'confirmed', AturanPassword::min(8)],
        ], self::PESAN);

        $user = User::create([
            'name' => $sesi->nama,
            'username' => Str::lower($data['username']),
            'email' => Str::lower($data['email']),
            'no_hp' => $data['no_hp'],
            'password' => $data['password'],
        ]);

        $sesi->forceFill(['user_id' => $user->id])->save();
        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('laporan.show', $sesi)->with('sukses', 'Akun berhasil dibuat. Laporan ini tersimpan di akunmu dan bisa dibuka lagi kapan saja dari menu "Akun Saya".');
    }

    /** Tidak perlu membuat akun bila laporan belum terbuka atau sesi sudah punya pemilik. */
    private function arahkanBilaTidakPerlu(Request $request, SesiTes $sesi)
    {
        if (! $sesi->laporanTerbuka()) {
            return redirect()->route('hasil.show', $sesi);
        }
        if ($sesi->user_id) {
            return redirect()->route('laporan.show', $sesi);
        }
        if ($request->user() && ! $request->user()->is_admin) {
            $sesi->forceFill(['user_id' => $request->user()->id])->save();

            return redirect()->route('laporan.show', $sesi)->with('sukses', 'Laporan disimpan ke akunmu.');
        }

        return null;
    }

    /* ---------- Masuk / keluar ---------- */

    public function formMasuk(Request $request)
    {
        if ($request->user() && ! $request->user()->is_admin) {
            return redirect()->route('akun.index');
        }

        return view('akun.masuk');
    }

    public function masuk(Request $request)
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string'],
        ], ['login.required' => 'Isi username atau email.', 'password.required' => 'Isi password.']);

        $kolom = str_contains($data['login'], '@') ? 'email' : 'username';
        $kredensial = [$kolom => Str::lower(trim($data['login'])), 'password' => $data['password'], 'is_admin' => false];

        if (! Auth::attempt($kredensial, $request->boolean('ingat'))) {
            return back()->withErrors(['login' => 'Username/email atau password salah.'])->onlyInput('login');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('akun.index'));
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }

    /* ---------- Akun saya ---------- */

    public function index(Request $request)
    {
        $user = $request->user();
        if ($user->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return view('akun.index', ['user' => $user, 'sesi' => $user->sesiTes()->with('modul')->get()]);
    }

    public function perbarui(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'no_hp' => ['required', 'regex:/^(\+?62|0)[0-9]{8,13}$/'],
            'password_lama' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'confirmed', AturanPassword::min(8)],
        ], self::PESAN + ['password_lama.current_password' => 'Password lama salah.', 'password_lama.required_with' => 'Isi password lama untuk mengganti password.']);

        $user->no_hp = $data['no_hp'];
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return back()->with('sukses', 'Data akun diperbarui.');
    }

    /** Simpan hasil tes yang dibuka dari tautan ke akun yang sedang login. */
    public function klaim(Request $request, SesiTes $sesi)
    {
        abort_if($request->user()->is_admin, 403);
        if (! $sesi->user_id) {
            $sesi->forceFill(['user_id' => $request->user()->id])->save();
        }

        return back()->with('sukses', 'Hasil tes disimpan ke akunmu.');
    }

    /* ---------- Lupa password ---------- */

    public function formLupa()
    {
        return view('akun.lupa');
    }

    public function kirimLupa(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);
        $user = User::where('email', Str::lower($request->email))->where('is_admin', false)->first();
        if ($user) {
            Password::sendResetLink(['email' => $user->email]);
        }

        // Pesan sama untuk email terdaftar maupun tidak, supaya daftar email tidak bisa ditebak.
        return back()->with('sukses', 'Jika email tersebut terdaftar, tautan untuk mengatur ulang password sudah kami kirim. Periksa juga folder spam.');
    }

    public function formReset(Request $request, string $token)
    {
        return view('akun.reset', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', AturanPassword::min(8)],
        ], self::PESAN);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('akun.masuk')->with('sukses', 'Password berhasil diubah. Silakan masuk.')
            : back()->withErrors(['email' => 'Tautan reset tidak valid atau sudah kedaluwarsa. Minta tautan baru.']);
    }
}
