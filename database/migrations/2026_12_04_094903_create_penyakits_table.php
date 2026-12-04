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
        Schema::create('penyakits', function (Blueprint $table) { // nama tabel sengaja dalam bentuk tunggal untuk kemudahan membaca
            $table->id();
            $table->string('kode', 5)->unique(); // contoh: P01
            $table->string('nama'); // contoh: Bercak Daun Cercospora
            $table->string('penyebab')->nullable(); // contoh: Jamur Cercospora capsici
            $table->enum('jenis', ['penyakit', 'hama']); // jenis gangguan
            $table->text('deskripsi')->nullable(); // penjelasan singkat
            $table->text('pengendalian')->nullable(); // saran untuk petani
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyakits');
    }
};
