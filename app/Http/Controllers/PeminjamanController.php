<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PeminjamanController extends Controller
{
    // Halaman utama: daftar buku yang dapat dipinjam
    public function index()
    {
        $bukus = Buku::orderBy('id', 'asc')->get();

        return view('perpus_peminjaman', [
            'bukus' => $bukus
        ]);
    }

    // Halaman detail buku + form peminjaman
    public function detail(Request $request, $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            Log::warning("Percobaan akses ID buku tidak terdaftar: " . $id);
            abort(404, "Buku dengan ID {$id} tidak terdaftar di katalog perpustakaan.");
        }

        // Debugging: periksa isi data mentah buku dengan ?debug=1
        if ($request->query('debug') == '1') {
            dd([
                'INFO_DEBUG' => 'Memeriksa isi data buku sebelum diproses',
                'id' => $id,
                'data_buku' => $buku->toArray()
            ]);
        }

        return view('perpus_pinjam_hasil', [
            'buku' => $buku,
            'jumlah' => null,
            'sisa_stok' => $buku->stok,
            'pesan_error' => null,
            'pesan_sukses' => null
        ]);
    }

    // Proses peminjaman buku (dibungkus try-catch)
    public function prosesPinjam(Request $request, $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            Log::warning("Percobaan peminjaman ID buku tidak terdaftar: " . $id);
            abort(404, "Buku dengan ID {$id} tidak terdaftar di katalog perpustakaan.");
        }

        $jumlah = $request->input('jumlah');

        try {
            if ($jumlah === null || $jumlah === '' || !is_numeric($jumlah)) {
                throw new \Exception("Jumlah pinjam wajib diisi dengan angka.");
            }

            $jumlah = (int) $jumlah;

            if ($jumlah <= 0) {
                throw new \Exception("Jumlah pinjam tidak boleh bernilai 0 atau negatif.");
            }

            if ($buku->stok <= 0) {
                throw new \Exception("Stok buku \"{$buku->judul_buku}\" sedang habis. Peminjaman tidak dapat diproses.");
            }

            if ($jumlah > $buku->stok) {
                throw new \Exception("Jumlah pinjam ({$jumlah}) melebihi stok yang tersedia ({$buku->stok} buku).");
            }

            $buku->stok = $buku->stok - $jumlah;
            $buku->save();

            Log::info("Peminjaman berhasil untuk buku ID {$id}", ['jumlah' => $jumlah, 'sisa_stok' => $buku->stok]);

            return view('perpus_pinjam_hasil', [
                'buku' => $buku,
                'jumlah' => $jumlah,
                'sisa_stok' => $buku->stok,
                'pesan_error' => null,
                'pesan_sukses' => "Peminjaman {$jumlah} buku berhasil diproses."
            ]);

        } catch (\Throwable $e) {

            Log::error("Error Peminjaman Buku ID {$id}: " . $e->getMessage(), [
                'file' => $e->getFile(),
                'baris' => $e->getLine()
            ]);

            return view('perpus_pinjam_hasil', [
                'buku' => $buku,
                'jumlah' => $jumlah,
                'sisa_stok' => $buku->stok,
                'pesan_error' => $e->getMessage(),
                'pesan_sukses' => null
            ]);
        }
    }
}
