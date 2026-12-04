<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penyakit extends Model
{
    // nama tabel tulis manual, karena Laravel akan menebak "penyakits"
    protected $table = "penyakit";

    protected $fillable = [
        'kode',
        'nama',
        'penyebab',
        'jenis',
        'deskripsi',
        'pengendalian',
    ];

    // Satu penyakit dapat disimpulkan oleh BANYAK aturan
    public function aturan(): HasMany {
        return $this->hasMany(Aturan::class);
    }

    // Riwayat konsultasi yang hasilnya adalah penyakit ini
    public function konsultasi(): HasMany {
        return $this->hasMany(Konsultasi::class);
    }

}
