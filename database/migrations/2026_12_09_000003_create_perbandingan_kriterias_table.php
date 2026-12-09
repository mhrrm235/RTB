<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perbandingan_kriterias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kriteria_baris_id')->constrained('kriterias')->cascadeOnDelete();
            $table->foreignId('kriteria_kolom_id')->constrained('kriterias')->cascadeOnDelete();
            $table->double('nilai');
            $table->timestamps();

            $table->unique(['kriteria_baris_id', 'kriteria_kolom_id'], 'perbandingan_unik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perbandingan_kriterias');
    }
};
