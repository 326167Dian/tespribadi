<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Khusus akun admin: pemilik (akses penuh) atau petugas (akses terbatas).
            // Pelanggan bernilai NULL.
            $table->string('peran', 20)->nullable()->after('is_admin');
            $table->boolean('aktif')->default(true)->after('peran');
            $table->timestamp('terakhir_masuk_at')->nullable()->after('aktif');
        });

        // Admin yang sudah ada dijadikan pemilik.
        DB::table('users')->where('is_admin', true)->update(['peran' => 'pemilik']);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['peran', 'aktif', 'terakhir_masuk_at']);
        });
    }
};
