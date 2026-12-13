<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // QRIS manual
            $table->string('bukti_bayar', 255)->nullable()->after('metode_bayar');
            $table->timestamp('bukti_dikirim_at')->nullable()->after('bukti_bayar');
            // GDC Pay (QRIS dinamis)
            $table->string('external_id', 64)->nullable()->after('bukti_dikirim_at');
            $table->string('gdc_reference_no', 100)->nullable()->after('external_id');
            $table->text('qr_content')->nullable()->after('gdc_reference_no');
            $table->dateTime('kedaluwarsa_at')->nullable()->after('qr_content');
            $table->timestamp('dicek_at')->nullable()->after('kedaluwarsa_at');
            $table->index('gdc_reference_no');
        });

        // Kolom Midtrans tidak dipakai lagi.
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['snap_token', 'midtrans_transaction_id']);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('snap_token', 100)->nullable();
            $table->string('midtrans_transaction_id', 100)->nullable();
        });
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['gdc_reference_no']);
            $table->dropColumn(['bukti_bayar', 'bukti_dikirim_at', 'external_id', 'gdc_reference_no', 'qr_content', 'kedaluwarsa_at', 'dicek_at']);
        });
    }
};
