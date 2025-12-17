<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama Teknisi / Supplier / Suku Cadang [cite: 24]
            $table->enum('category', ['Teknisi', 'Supplier', 'Suku Cadang']); // Klasifikasi sumber daya [cite: 24]
            $table->string('contact')->nullable(); // Kontak vendor/teknisi [cite: 24]
            $table->integer('stock_quantity')->default(0); // Spare Part Inventory tracking [cite: 24]
            $table->decimal('unit_price', 15, 2)->default(0); // Data keuangan/harga aset [cite: 24]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resources');
    }
};