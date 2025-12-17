<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repairs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade'); // Relasi ke Modul 1 [cite: 16]
            $table->text('diagnosis'); // Repair Data Entry [cite: 16]
            $table->text('action_taken'); // Tindakan perbaikan [cite: 16]
            $table->decimal('cost', 15, 2)->default(0); // Biaya perbaikan [cite: 16]
            $table->string('technician_name'); // Teknisi yang menangani [cite: 16]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repairs');
    }
};