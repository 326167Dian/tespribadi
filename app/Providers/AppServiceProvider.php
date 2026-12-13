<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Hak akses admin: 'pemilik' untuk aksi yang tidak boleh dilakukan petugas (mis. menghapus data).
        \Illuminate\Support\Facades\Gate::define('pemilik', fn (\App\Models\User $user) => $user->pemilik());

        // Pembatas permintaan per fungsi (penghitung terpisah per rute & IP).
        $batas = [
            'tes' => 20, 'bayar' => 10, 'bukti' => 6, 'status' => 60, 'webhook' => 120,
            'masuk' => 10, 'daftar' => 10, 'lupa' => 5, 'admin-login' => 5,
        ];
        foreach ($batas as $nama => $perMenit) {
            \Illuminate\Support\Facades\RateLimiter::for($nama, fn (\Illuminate\Http\Request $request) => \Illuminate\Cache\RateLimiting\Limit::perMinute($perMenit)->by($nama.'|'.$request->ip()));
        }

        \Illuminate\Auth\Notifications\ResetPassword::toMailUsing(function ($user, string $token) {
            $url = route('password.reset', ['token' => $token, 'email' => $user->email]);

            return (new \Illuminate\Notifications\Messages\MailMessage)
                ->subject('Atur ulang password '.config('app.name'))
                ->greeting('Assalamu\'alaikum '.$user->name.',')
                ->line('Kami menerima permintaan untuk mengatur ulang password akunmu.')
                ->action('Atur ulang password', $url)
                ->line('Tautan ini berlaku 60 menit. Jika kamu tidak meminta ini, abaikan email ini.')
                ->salutation('Salam, '.config('app.name'));
        });
    }
}
