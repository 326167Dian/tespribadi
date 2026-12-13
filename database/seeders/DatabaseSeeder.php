<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ModulTesSeeder::class);

        // Akun admin: isi ADMIN_EMAIL dan ADMIN_PASSWORD di .env sebelum seeding.
        $email = env('ADMIN_EMAIL') ?: 'admin@eramuslim.test';
        if (! User::where('email', $email)->exists()) {
            $password = env('ADMIN_PASSWORD') ?: Str::password(14, symbols: false);
            User::create([
                'name' => 'Administrator',
                'email' => $email,
                'password' => $password,
                'is_admin' => true,
                'peran' => User::PEMILIK,
                'aktif' => true,
            ]);
            if (! env('ADMIN_PASSWORD')) {
                $this->command?->warn("Akun admin dibuat: {$email} / {$password}  (simpan dan segera ganti)");
            } else {
                $this->command?->info("Akun admin dibuat: {$email}");
            }
        }
    }
}
