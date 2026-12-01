<?php

namespace App\Models;

class Laboratorium
{
    // Data sumber ruang laboratorium disimpan di dalam Model
    private static $daftar_lab = [
        [
            'kode_lab' => 'LAB01',
            'nama_lab' => 'Lab Pemrograman Dasar',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc' => 40,
            'status' => 'Tersedia',
            'fasilitas' => 'PC Core i5, Proyektor, AC, Visual Studio Code, XAMPP'
        ],
        [
            'kode_lab' => 'LAB02',
            'nama_lab' => 'Lab Jaringan Komputer',
            'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.',
            'kapasitas_pc' => 30,
            'status' => 'Sedang Maintenance',
            'fasilitas' => 'Router Mikrotik, Switch Cisco, Kabel UTP, Cisco Packet Tracer'
        ],
        [
            'kode_lab' => 'LAB03',
            'nama_lab' => 'Lab Multimedia & Game',
            'penanggung_jawab' => 'Dr. Budi Santoso, M.Kom.',
            'kapasitas_pc' => 25,
            'status' => 'Tersedia',
            'fasilitas' => 'PC Core i7 + GPU RTX, VR Headset, Unity, Blender'
        ],
        [
            'kode_lab' => 'LAB04',
            'nama_lab' => 'Lab Basis Data',
            'penanggung_jawab' => 'Andi Saputra, S.Kom., M.Kom.',
            'kapasitas_pc' => 35,
            'status' => 'Tersedia',
            'fasilitas' => 'PC Core i5, Proyektor, MySQL, PostgreSQL, DBeaver'
        ],
        [
            'kode_lab' => 'LAB05',
            'nama_lab' => 'Lab Kecerdasan Buatan',
            'penanggung_jawab' => 'Dewi Lestari, S.T., M.Kom.',
            'kapasitas_pc' => 20,
            'status' => 'Sedang Maintenance',
            'fasilitas' => 'Workstation GPU, Python, Jupyter Notebook, TensorFlow'
        ]
    ];

    // Method 1: Mengambil seluruh data laboratorium
    public static function ambilSemuaLab()
    {
        return self::$daftar_lab;
    }

    // Method 2: Mencari satu laboratorium berdasarkan kode lab
    public static function cariKodeLab($kode)
    {
        foreach (self::$daftar_lab as $lab) {
            if (strtoupper($lab['kode_lab']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    // Method 3: Memfilter daftar laboratorium berdasarkan status
    public static function filterBerdasarkanStatus($status)
    {
        $hasil = [];
        foreach (self::$daftar_lab as $lab) {
            if (strtolower($lab['status']) === strtolower($status)) {
                $hasil[] = $lab;
            }
        }
        return $hasil;
    }
}
