<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nim' => '2210114001', 'nama' => 'Budi Santoso',     'jurusan' => 'Teknik Informatika', 'ipk' => 3.85],
            ['nim' => '2210114002', 'nama' => 'Siti Nurhaliza',   'jurusan' => 'Teknik Informatika', 'ipk' => 3.72],
            ['nim' => '2210114003', 'nama' => 'Andi Pratama',     'jurusan' => 'Sistem Informasi',   'ipk' => 3.40],
            ['nim' => '2210114004', 'nama' => 'Dewi Lestari',     'jurusan' => 'Sistem Informasi',   'ipk' => 3.91],
            ['nim' => '2210114005', 'nama' => 'Rizky Ramadhan',   'jurusan' => 'Teknik Informatika', 'ipk' => 3.15],
            ['nim' => '2210114006', 'nama' => 'Nabila Putri',     'jurusan' => 'Manajemen Informatika', 'ipk' => 3.60],
            ['nim' => '2210114007', 'nama' => 'Fajar Nugroho',    'jurusan' => 'Teknik Informatika', 'ipk' => 2.95],
            ['nim' => '2210114008', 'nama' => 'Ayu Wulandari',    'jurusan' => 'Sistem Informasi',   'ipk' => 3.55],
            ['nim' => '2210114009', 'nama' => 'Dimas Saputra',    'jurusan' => 'Teknik Komputer',    'ipk' => 3.28],
            ['nim' => '2210114010', 'nama' => 'Rina Kartika',     'jurusan' => 'Teknik Informatika', 'ipk' => 3.80],
        ];

        foreach ($data as $row) {
            Mahasiswa::updateOrCreate(['nim' => $row['nim']], $row);
        }
    }
}
