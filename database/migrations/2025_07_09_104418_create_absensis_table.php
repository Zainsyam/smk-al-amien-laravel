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
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->foreignId('guru_id')->constrained('guru');
            $table->foreignId('siswa_id')->constrained('siswa');
            $table->foreignId('kelas_id')->constrained('kelas');
            $table->foreignId('tahunajaran_id')->constrained('tahunajarans', 'idtahunajaran');
            $table->boolean('is_hadir')->default(false);
            $table->boolean('is_alpa')->default(false);
            $table->boolean('is_izin')->default(false);
            $table->boolean('is_sakit')->default(false);
            $table->boolean('is_pulang')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
