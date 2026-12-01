<?php

namespace Tests\Feature;

use App\Models\Buku;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerpustakaanTest extends TestCase
{
    use RefreshDatabase;

    // 1. Positive Test: halaman utama peminjaman dapat diakses dan menampilkan data buku
    public function test_halaman_peminjaman_dapat_diakses(): void
    {
        Buku::create(['kode_buku' => 'BK001', 'judul_buku' => 'Pemrograman Web Laravel', 'penulis' => 'Septa', 'stok' => 5]);

        $response = $this->get('/perpus/peminjaman');

        $response->assertStatus(200);
        $response->assertSee('Sistem Peminjaman Buku E-Perpustakaan');
        $response->assertSee('Pemrograman Web Laravel');
    }

    // 1b. Positive Test: peminjaman normal mengurangi stok dengan benar
    public function test_peminjaman_normal_mengurangi_stok(): void
    {
        $buku = Buku::create(['kode_buku' => 'BK002', 'judul_buku' => 'Basis Data', 'penulis' => 'Budi', 'stok' => 5]);

        $response = $this->post('/perpus/peminjaman/' . $buku->id . '/pinjam', ['jumlah' => 2]);

        $response->assertStatus(200);
        $response->assertSee('Peminjaman 2 buku berhasil diproses.');
        $this->assertEquals(3, $buku->fresh()->stok);
    }

    // 2. Exception Test: input kosong tidak membuat aplikasi crash
    public function test_error_handling_saat_jumlah_pinjam_kosong(): void
    {
        $buku = Buku::create(['kode_buku' => 'BK003', 'judul_buku' => 'Jaringan Komputer', 'penulis' => 'Rina', 'stok' => 5]);

        $response = $this->post('/perpus/peminjaman/' . $buku->id . '/pinjam', ['jumlah' => '']);

        $response->assertStatus(200);
        $response->assertSee('Jumlah pinjam wajib diisi dengan angka.');
        $this->assertEquals(5, $buku->fresh()->stok);
    }

    // 2b. Exception Test: stok habis ditangkap blok try-catch
    public function test_error_handling_saat_stok_buku_habis(): void
    {
        $buku = Buku::create(['kode_buku' => 'BK004', 'judul_buku' => 'Kecerdasan Buatan', 'penulis' => 'Dewi', 'stok' => 0]);

        $response = $this->post('/perpus/peminjaman/' . $buku->id . '/pinjam', ['jumlah' => 1]);

        $response->assertStatus(200);
        $response->assertSee('sedang habis');
    }

    // 2c. Exception Test: jumlah negatif / melebihi stok ditolak
    public function test_error_handling_saat_jumlah_negatif_atau_melebihi_stok(): void
    {
        $buku = Buku::create(['kode_buku' => 'BK005', 'judul_buku' => 'Etika Profesi', 'penulis' => 'Andi', 'stok' => 2]);

        $this->post('/perpus/peminjaman/' . $buku->id . '/pinjam', ['jumlah' => -3])
            ->assertStatus(200)
            ->assertSee('tidak boleh bernilai 0 atau negatif');

        $this->post('/perpus/peminjaman/' . $buku->id . '/pinjam', ['jumlah' => 10])
            ->assertStatus(200)
            ->assertSee('melebihi stok');

        $this->assertEquals(2, $buku->fresh()->stok);
    }

    // 3. Negative Test: ID buku palsu mengembalikan 404
    public function test_id_buku_tidak_terdaftar_menampilkan_error_404(): void
    {
        $response = $this->get('/perpus/peminjaman/99999');

        $response->assertStatus(404);
        $response->assertSee('tidak terdaftar di katalog perpustakaan');
    }
}
