<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\HasilController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\TesController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/privasi', [BerandaController::class, 'privasi'])->name('privasi');
Route::get('/syarat', [BerandaController::class, 'syarat'])->name('syarat');
Route::get('/tipe/{kode}', [BerandaController::class, 'tipe'])->where('kode', '[EIei][SNsn][TFtf][JPjp]')->name('tipe');

Route::get('/tes/{modul}', [TesController::class, 'show'])->name('tes.show');
Route::post('/tes/{modul}', [TesController::class, 'simpan'])->middleware('throttle:tes')->name('tes.simpan');

Route::get('/hasil/{sesi}', [HasilController::class, 'show'])->name('hasil.show');
Route::get('/laporan/{sesi}', [HasilController::class, 'laporan'])->name('laporan.show');

Route::post('/hasil/{sesi}/bayar', [PembayaranController::class, 'buat'])->middleware('throttle:bayar')->name('bayar.buat');
Route::get('/pembayaran/qris/{orderId}', [PembayaranController::class, 'qris'])->name('bayar.qris');
Route::post('/pembayaran/qris/{orderId}/bukti', [PembayaranController::class, 'kirimBukti'])->middleware('throttle:bukti')->name('bayar.qris.bukti');
Route::get('/pembayaran/gdc/{orderId}', [PembayaranController::class, 'gdc'])->name('bayar.gdc');
Route::get('/pembayaran/gdc/{orderId}/status', [PembayaranController::class, 'gdcStatus'])->middleware('throttle:status')->name('bayar.gdc.status');

// Notifikasi pembayaran yang diteruskan hub QRIS (mysifacenter.my.id). Daftarkan URL ini
// sebagai callback_url cabang di admin hub.
Route::post('/webhooks/hub-qris/notification', [PembayaranController::class, 'hubNotifikasi'])->middleware('throttle:webhook')->name('hubqris.notifikasi');

// Akun pelanggan
Route::get('/akun/buat/{sesi}', [AkunController::class, 'buat'])->name('akun.buat');
Route::post('/akun/buat/{sesi}', [AkunController::class, 'simpan'])->middleware('throttle:daftar')->name('akun.simpan');
Route::get('/masuk', [AkunController::class, 'formMasuk'])->name('akun.masuk');
Route::post('/masuk', [AkunController::class, 'masuk'])->middleware('throttle:masuk')->name('akun.masuk.proses');
Route::get('/lupa-password', [AkunController::class, 'formLupa'])->name('password.request');
Route::post('/lupa-password', [AkunController::class, 'kirimLupa'])->middleware('throttle:lupa')->name('password.email');
Route::get('/reset-password/{token}', [AkunController::class, 'formReset'])->name('password.reset');
Route::post('/reset-password', [AkunController::class, 'reset'])->middleware('throttle:masuk')->name('password.update');
Route::middleware('auth')->group(function () {
    Route::get('/akun', [AkunController::class, 'index'])->name('akun.index');
    Route::put('/akun', [AkunController::class, 'perbarui'])->name('akun.perbarui');
    Route::post('/keluar', [AkunController::class, 'keluar'])->name('akun.keluar');
    Route::post('/hasil/{sesi}/simpan', [AkunController::class, 'klaim'])->name('akun.klaim');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [Admin\AuthController::class, 'form'])->name('login');
    Route::post('/login', [Admin\AuthController::class, 'login'])->middleware('throttle:admin-login')->name('login.proses');

    Route::middleware('admin')->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/hasil', [Admin\DashboardController::class, 'hasil'])->name('hasil');
        Route::get('/order', [Admin\DashboardController::class, 'order'])->name('order');
        Route::post('/order/{order}/lunas', [Admin\DashboardController::class, 'tandaiLunas'])->name('order.lunas');
        Route::get('/order/{order}/bukti', [Admin\DashboardController::class, 'bukti'])->name('order.bukti');
        Route::get('/modul', [Admin\DashboardController::class, 'modul'])->name('modul');
        Route::get('/pembayaran', [Admin\PembayaranController::class, 'edit'])->name('pembayaran');
        Route::put('/pembayaran', [Admin\PembayaranController::class, 'update'])->name('pembayaran.update');

        // Kelola admin (pemilik & petugas) -- khusus pemilik.
        Route::middleware('pemilik')->group(function () {
            Route::resource('pengguna', Admin\PenggunaController::class)
                ->except('show')
                ->parameters(['pengguna' => 'pengguna']);
        });
        Route::put('/modul/{modulTes:id}', [Admin\DashboardController::class, 'updateModul'])->name('modul.update');

        // Kelola soal (butir pertanyaan) tiap modul tes.
        Route::prefix('modul/{modul}/pertanyaan')->name('modul.pertanyaan.')->group(function () {
            Route::get('/', [Admin\PertanyaanController::class, 'index'])->name('index');
            Route::get('/tambah', [Admin\PertanyaanController::class, 'create'])->name('create');
            Route::post('/', [Admin\PertanyaanController::class, 'store'])->name('store');
            Route::get('/{pertanyaan}/ubah', [Admin\PertanyaanController::class, 'edit'])->name('edit');
            Route::put('/{pertanyaan}', [Admin\PertanyaanController::class, 'update'])->name('update');
            Route::delete('/{pertanyaan}', [Admin\PertanyaanController::class, 'destroy'])->name('destroy');
            Route::post('/{pertanyaan}/naik', [Admin\PertanyaanController::class, 'naik'])->name('naik');
            Route::post('/{pertanyaan}/turun', [Admin\PertanyaanController::class, 'turun'])->name('turun');
        });
    });
});
