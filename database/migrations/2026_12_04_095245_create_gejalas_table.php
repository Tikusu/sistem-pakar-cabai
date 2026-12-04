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
        Schema::create('gejala', function (Blueprint $table) { // nama tabel sengaja dibuat bentuk tunggal untuk kemudahan membaca
            $table->id();
            $table->string('kode', 5)->unique(); // contoh: G01
            $table->string('nama'); // pernyataan gejala
            $table->string('pertanyaan'); // kalimat tanya untuk petani
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gejala');
    }
};
