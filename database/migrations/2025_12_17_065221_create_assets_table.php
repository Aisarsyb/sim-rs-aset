<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id(); // ID unik aset [cite: 39]
            $table->string('name'); // Nama alat/aset [cite: 39]
            $table->string('barcode')->unique(); // Generator Barcode 
            $table->string('building'); // Klasifikasi Gedung (Gedung A, B, dll) 
            $table->string('room'); // Klasifikasi Ruangan (ICU, IGD, dll) 
            $table->enum('status', ['Baik', 'Rusak', 'Perawatan'])->default('Baik'); // Kondisi aset [cite: 39]
            $table->string('image')->nullable(); // Foto aset untuk identifikasi visual 
            $table->text('description')->nullable(); // Keterangan tambahan
            $table->timestamps(); // Mencatat kapan data dibuat & diupdate
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};