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
        Schema::create('aturan', function (Blueprint $table) { // nama tabel sengaja dibuat bentuk tunggal untuk kemudahan membaca
            $table->id();
            $table->string('kode', 5)->unique(); // contoh: R01
            $table->foreignId('penyakit_id')->constrained('penyakit')->restrictOnDelete();
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aturan');
    }
};
