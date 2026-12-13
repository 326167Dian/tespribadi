<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:atur', function () {
    $email = trim((string) $this->ask('Email admin'));
    $password = (string) $this->secret('Password baru (minimal 8 karakter)');
    $ulang = (string) $this->secret('Ulangi password');

    $v = Validator::make(
        ['email' => $email, 'password' => $password, 'password_confirmation' => $ulang],
        ['email' => ['required', 'email'], 'password' => ['required', 'min:8', 'confirmed']]
    );
    if ($v->fails()) {
        foreach ($v->errors()->all() as $e) {
            $this->error($e);
        }

        return 1;
    }

    // Pakai akun dengan email ini bila ada; jika tidak, pakai akun admin pertama (termasuk yang emailnya kosong).
    $user = User::where('email', $email)->first()
        ?? User::where('is_admin', true)->orderBy('id')->first()
        ?? new User(['name' => 'Administrator']);

    $user->forceFill(['email' => $email, 'password' => $password, 'is_admin' => true, 'peran' => User::PEMILIK, 'aktif' => true])->save();

    $this->info("Akun pemilik siap. Login di /admin/login dengan email {$email}.");

    return 0;
})->purpose('Buat atau ubah email & password akun admin');
