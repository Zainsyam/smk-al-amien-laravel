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
        Schema::create('nilai_psikomotoriks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswa');
            $table->foreignId('guru_id')->constrained('guru');
            $table->foreignId('kelas_id')->constrained('kelas');
            $table->foreignId('tahunajaran_id')->constrained('tahunajarans', 'idtahunajaran');
            $table->boolean('is_baik')->default(false);
            $table->boolean('is_kurangbaik')->default(false);
            $table->boolean('is_buruk')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_psikomotoriks');
    }
};
