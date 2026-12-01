<?php

namespace Tests\Feature;

use App\Models\Buku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanBukuTest extends TestCase
{
    use RefreshDatabase;

    private function isiData(): void
    {
        Buku::create(['kode_buku' => 'BK001', 'judul_buku' => 'Pemrograman Web Laravel', 'penulis' => 'Septa', 'stok' => 5]);
        Buku::create(['kode_buku' => 'BK002', 'judul_buku' => 'Basis Data Lanjut', 'penulis' => 'Budi', 'stok' => 0]);
    }

    public function test_halaman_laporan_menampilkan_semua_buku_dan_rekap(): void
    {
        $this->isiData();

        $response = $this->get('/perpus/laporan');

        $response->assertStatus(200);
        $response->assertSee('Laporan Stok Buku E-Perpustakaan');
        $response->assertSee('Pemrograman Web Laravel');
        $response->assertSee('Basis Data Lanjut');
    }

    public function test_filter_status_habis_hanya_menampilkan_buku_stok_nol(): void
    {
        $this->isiData();

        $response = $this->get('/perpus/laporan?status=Habis');

        $response->assertStatus(200);
        $response->assertSee('Basis Data Lanjut');
        $response->assertDontSee('Pemrograman Web Laravel');
    }

    public function test_export_pdf_menghasilkan_file_pdf(): void
    {
        $this->isiData();

        $response = $this->get('/perpus/laporan/pdf?status=Semua&mode=download');

        $response->assertStatus(200);
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_export_excel_menghasilkan_csv_dengan_bom(): void
    {
        $this->isiData();

        $response = $this->get('/perpus/laporan/excel?status=Tersedia');

        $response->assertStatus(200);
        $isi = $response->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $isi);
        $this->assertStringContainsString('Pemrograman Web Laravel', $isi);
        $this->assertStringNotContainsString('Basis Data Lanjut', $isi);
    }
}
