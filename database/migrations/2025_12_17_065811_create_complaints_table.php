<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade'); // Identitas aset [cite: 16]
            $table->text('description'); // Deskripsi kerusakan [cite: 16]
            $table->string('reporter'); // Nama pelapor keluhan [cite: 16]
           $table->enum('status', ['Baru', 'Dalam Proses', 'Selesai'])->default('Baru'); // Complaint Status Tracking [cite: 16]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};