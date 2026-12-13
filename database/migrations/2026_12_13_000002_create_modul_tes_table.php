<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modul_tes', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique();          // kepribadian, kekuatan, purpose, muslim
            $table->string('slug', 60)->unique();
            $table->string('nama', 150);
            $table->string('tagline', 255)->nullable();
            $table->text('deskripsi')->nullable();
            $table->unsignedSmallInteger('durasi_menit')->default(5);
            $table->unsignedInteger('harga')->default(0);  // harga laporan lengkap (Rupiah)
            $table->unsignedSmallInteger('urutan')->default(1);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('pertanyaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('modul_tes_id')->constrained('modul_tes')->cascadeOnDelete();
            $table->unsignedSmallInteger('urutan')->default(1);
            $table->text('teks');
            $table->string('dimensi', 30);                 // EI/SN/TF/JP, kode kekuatan, kode area
            $table->string('kutub', 5)->nullable();        // huruf yang didukung bila "setuju" (khusus kepribadian)
            $table->boolean('terbalik')->default(false);   // item unfavorable (modul selain kepribadian)
            $table->boolean('aktif')->default(true);
            $table->timestamps();
            $table->index(['modul_tes_id', 'urutan']);
        });

        Schema::create('sesi_tes', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('modul_tes_id')->constrained('modul_tes');
            $table->string('nama', 100);
            $table->string('email', 150);
            $table->json('jawaban');
            $table->json('skor');
            $table->string('hasil_kode', 60)->nullable();   // mis. INTJ, atau kode kekuatan teratas
            $table->timestamp('laporan_terbuka_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->index('email');
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id', 50)->unique();
            $table->foreignId('sesi_tes_id')->constrained('sesi_tes')->cascadeOnDelete();
            $table->string('nama', 100);
            $table->string('email', 150);
            $table->unsignedInteger('jumlah');
            $table->string('status', 20)->default('pending'); // pending, lunas, gagal, kedaluwarsa
            $table->string('snap_token', 100)->nullable();
            $table->string('metode_bayar', 50)->nullable();
            $table->string('midtrans_transaction_id', 100)->nullable();
            $table->timestamp('dibayar_at')->nullable();
            $table->json('data_notifikasi')->nullable();
            $table->string('catatan', 255)->nullable();
            $table->timestamps();
            $table->index('status');
        });

        Schema::create('pengaturan', function (Blueprint $table) {
            $table->id();
            $table->string('kunci', 60)->unique();
            $table->text('nilai')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('sesi_tes');
        Schema::dropIfExists('pertanyaan');
        Schema::dropIfExists('modul_tes');
    }
};
