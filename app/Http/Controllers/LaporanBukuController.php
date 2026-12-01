<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanBukuController extends Controller
{
    // Mengambil data buku dari database sesuai filter status stok
    private function ambilDataBuku($status = 'Semua')
    {
        $query = Buku::orderBy('kode_buku', 'asc');

        if ($status === 'Tersedia') {
            $query->where('stok', '>', 0);
        } elseif ($status === 'Habis') {
            $query->where('stok', '<=', 0);
        }

        return $query->get();
    }

    // Menghitung rekapitulasi koleksi buku
    private function hitungRekap($bukus)
    {
        return [
            'jumlah_judul'  => $bukus->count(),
            'total_stok'    => $bukus->sum('stok'),
            'judul_tersedia'=> $bukus->where('stok', '>', 0)->count(),
            'judul_habis'   => $bukus->where('stok', '<=', 0)->count(),
        ];
    }

    // Validasi nilai filter agar hanya menerima pilihan yang tersedia
    private function statusValid(Request $request)
    {
        $status = $request->query('status', 'Semua');
        return in_array($status, ['Semua', 'Tersedia', 'Habis']) ? $status : 'Semua';
    }

    // 1. Halaman laporan di web (/perpus/laporan)
    public function index(Request $request)
    {
        $status = $this->statusValid($request);
        $bukus = $this->ambilDataBuku($status);

        return view('perpus_laporan_index', [
            'bukus' => $bukus,
            'status_aktif' => $status,
            'rekap' => $this->hitungRekap($bukus)
        ]);
    }

    // 2. Export PDF dengan DomPDF (/perpus/laporan/pdf)
    public function exportPdf(Request $request)
    {
        $status = $this->statusValid($request);
        $mode = $request->query('mode', 'download'); // 'download' atau 'stream'
        $bukus = $this->ambilDataBuku($status);

        $pdf = Pdf::loadView('perpus_laporan_pdf', [
            'bukus' => $bukus,
            'status_aktif' => $status,
            'rekap' => $this->hitungRekap($bukus),
            'tanggal_cetak' => date('d F Y')
        ])->setPaper('a4', 'portrait');

        $nama_file = 'Laporan-Stok-Buku-' . $status . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 3. Export Excel / CSV dengan UTF-8 BOM (/perpus/laporan/excel)
    public function exportExcel(Request $request)
    {
        $status = $this->statusValid($request);
        $bukus = $this->ambilDataBuku($status);
        $rekap = $this->hitungRekap($bukus);

        $nama_file = 'Laporan-Stok-Buku-' . $status . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($bukus, $rekap, $status) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar terbaca rapi di Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['LAPORAN STOK BUKU E-PERPUSTAKAAN KAMPUS'], ';');
            fputcsv($handle, ['Filter Status: ' . $status, 'Tanggal Cetak: ' . date('d-m-Y')], ';');
            fputcsv($handle, [], ';');

            // Header kolom
            fputcsv($handle, ['No', 'Kode Buku', 'Judul Buku', 'Penulis', 'Stok', 'Status'], ';');

            // Isi data
            $no = 1;
            foreach ($bukus as $buku) {
                fputcsv($handle, [
                    $no++,
                    $buku->kode_buku,
                    $buku->judul_buku,
                    $buku->penulis,
                    $buku->stok,
                    $buku->stok > 0 ? 'Tersedia' : 'Habis'
                ], ';');
            }

            // Rekapitulasi
            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', 'JUMLAH JUDUL BUKU', '', $rekap['jumlah_judul']], ';');
            fputcsv($handle, ['', '', 'TOTAL STOK (BUKU)', '', $rekap['total_stok']], ';');
            fputcsv($handle, ['', '', 'JUDUL TERSEDIA', '', $rekap['judul_tersedia']], ';');
            fputcsv($handle, ['', '', 'JUDUL STOK HABIS', '', $rekap['judul_habis']], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}
