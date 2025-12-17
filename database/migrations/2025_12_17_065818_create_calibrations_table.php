<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calibrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade'); // Khusus alat medis [cite: 20]
            $table->date('calibration_date'); // Calibration Schedule Data Entry [cite: 20]
            $table->date('valid_until'); // Tanggal pengingat kalibrasi ulang [cite: 20]
            $table->string('vendor'); // Vendor pelaksana kalibrasi [cite: 20]
            $table->string('certificate_no')->nullable(); // Nomor sertifikat kalibrasi [cite: 20]
           $table->enum('result', ['Lulus', 'Tidak Lulus'])->default('Lulus'); // Hasil kalibrasi [cite: 20]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calibrations');
    }
};