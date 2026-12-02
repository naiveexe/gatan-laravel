<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Data dummy untuk persiapan uji Pertemuan 15 (API Mahasiswa & Katalog Buku)
        $this->call([
            MahasiswaSeeder::class,
            BukuSeeder::class,
        ]);
    }
}
