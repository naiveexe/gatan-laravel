<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kode_buku' => 'BK001', 'judul_buku' => 'Pemrograman Web dengan Laravel',  'penulis' => 'Septa',            'stok' => 5],
            ['kode_buku' => 'BK002', 'judul_buku' => 'Dasar-Dasar Basis Data',          'penulis' => 'Budi Raharjo',     'stok' => 3],
            ['kode_buku' => 'BK003', 'judul_buku' => 'Algoritma dan Struktur Data',     'penulis' => 'Rinaldi Munir',    'stok' => 4],
            ['kode_buku' => 'BK004', 'judul_buku' => 'Jaringan Komputer',               'penulis' => 'Andrew Tanenbaum', 'stok' => 2],
            ['kode_buku' => 'BK005', 'judul_buku' => 'Kecerdasan Buatan',               'penulis' => 'Suyanto',          'stok' => 0],
            ['kode_buku' => 'BK006', 'judul_buku' => 'Rekayasa Perangkat Lunak',        'penulis' => 'Roger Pressman',   'stok' => 6],
            ['kode_buku' => 'BK007', 'judul_buku' => 'Sistem Operasi',                  'penulis' => 'Abraham Silberschatz', 'stok' => 1],
            ['kode_buku' => 'BK008', 'judul_buku' => 'Pemrograman Python untuk Pemula', 'penulis' => 'Jubilee Enterprise',   'stok' => 7],
            ['kode_buku' => 'BK009', 'judul_buku' => 'Keamanan Jaringan Komputer',      'penulis' => 'Dony Ariyus',      'stok' => 0],
            ['kode_buku' => 'BK010', 'judul_buku' => 'Interaksi Manusia dan Komputer',  'penulis' => 'Insap Santosa',    'stok' => 4],
        ];

        foreach ($data as $row) {
            Buku::updateOrCreate(['kode_buku' => $row['kode_buku']], $row);
        }
    }
}
