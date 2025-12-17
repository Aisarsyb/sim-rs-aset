<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade'); // Relasi ke Modul 1 [cite: 12]
            $table->date('schedule_date'); // Maintenance Schedule Entry [cite: 12]
            $table->date('completion_date')->nullable(); // Maintenance Record Data Entry [cite: 12]
            $table->text('task_description'); // Maintenance Form Setup [cite: 12]
            $table->enum('status', ['Jadwal', 'Selesai'])->default('Jadwal'); // Status monitoring [cite: 12]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};