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
        Schema::create('training_models', function (Blueprint $table) {
            $table->id();
            $table->enum('afektif', ['baik', 'kurangbaik', 'buruk']);
            $table->enum('psikomotorik', ['baik', 'kurangbaik', 'buruk']);
            $table->enum('label', ['berprestasi', 'tidak berprestasi']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_models');
    }
};
