<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;


    // Urutan penting: penyakit & gejala dulu, baru aturan (karena aturan memakai keduanya).
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            PenyakitSeeder::class,
            GejalaSeeder::class,
            AturanSeeder::class,
        ]);
    }
}
