<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk menambah kolom keuangan.
     */
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            // Penyesuaian Modul 5: Untuk pelacakan nilai aset & penyusutan (Depreciation Tracking)
            $table->decimal('purchase_price', 15, 2)->nullable()->after('image'); 
            $table->date('purchase_date')->nullable()->after('purchase_price');
        });
    }

    /**
     * Batalkan migrasi jika terjadi kesalahan.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn(['purchase_price', 'purchase_date']);
        });
    }
};