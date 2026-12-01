<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    // Halaman utama direktori laboratorium (/laboratorium)
    public function index()
    {
        $lab = Laboratorium::ambilSemuaLab();

        $total_pc = 0;
        foreach ($lab as $item) {
            $total_pc += $item['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Direktori & Inventaris Laboratorium Komputer',
            'data_lab'      => $lab,
            'total_pc'      => $total_pc,
            'filter_aktif'  => 'Semua'
        ]);
    }

    // Halaman detail satu laboratorium (/laboratorium/detail/{kode})
    public function detail($kode)
    {
        $lab_pilihan = Laboratorium::cariKodeLab($kode);

        if (!$lab_pilihan) {
            abort(404, 'Data Laboratorium dengan kode tersebut tidak ditemukan.');
        }

        return view('lab_detail', [
            'lab' => $lab_pilihan
        ]);
    }

    // Halaman filter berdasarkan status (/laboratorium/status/{status?})
    public function statusLab($status = 'Tersedia')
    {
        // URL "Maintenance" diarahkan ke status 'Sedang Maintenance'
        if (strtolower($status) === 'maintenance') {
            $status = 'Sedang Maintenance';
        }

        $lab = Laboratorium::filterBerdasarkanStatus($status);

        $total_pc = 0;
        foreach ($lab as $item) {
            $total_pc += $item['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul_halaman' => 'Laboratorium dengan Status: ' . $status,
            'data_lab'      => $lab,
            'total_pc'      => $total_pc,
            'filter_aktif'  => $status
        ]);
    }
}
