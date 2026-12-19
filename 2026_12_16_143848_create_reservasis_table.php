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
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasien')->cascadeOnDelete();
            $table->foreignId('jadwal_dokter_id')->constrained('jadwal_dokter')->restrictOnDelete();
            $table->date('tanggal_kunjungan');
            $table->text('keluhan')->nullable();
            $table->string('surat_rujukan')->nullable();
            $table->enum('status', ['menunggu', 'dikonfirmasi', 'selesai', 'batal'])->default('menunggu');
            $table->timestamps();
            $table->index(['jadwal_dokter_id', 'tanggal_kunjungan', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};