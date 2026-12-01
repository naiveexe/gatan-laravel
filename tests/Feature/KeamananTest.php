<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Komentar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Pertemuan 19 - Audit & pengujian keamanan (XSS dan SQL Injection)
 */
class KeamananTest extends TestCase
{
    use RefreshDatabase;

    // ===== ANTI-XSS =====

    public function test_payload_script_pada_komentar_ditampilkan_sebagai_teks(): void
    {
        $this->post('/lab-keamanan/komentar', [
            'pengirim' => 'Penyerang',
            'isi_komentar' => "<script>alert('XSS-P19')</script>",
        ])->assertRedirect('/lab-keamanan');

        $response = $this->get('/lab-keamanan');

        $response->assertStatus(200);
        $response->assertDontSee("<script>alert('XSS-P19')</script>", false); // tag mentah tidak ada
        $response->assertSee("&lt;script&gt;alert(&#039;XSS-P19&#039;)&lt;/script&gt;", false); // tampil sebagai entitas
    }

    public function test_payload_img_onerror_pada_komentar_ditampilkan_sebagai_teks(): void
    {
        Komentar::create(['pengirim' => 'Penyerang', 'isi_komentar' => '<img src=x onerror=alert(1)>']);

        $response = $this->get('/lab-keamanan');

        $response->assertDontSee('<img src=x onerror=alert(1)>', false);
        $response->assertSee('&lt;img src=x onerror=alert(1)&gt;', false);
    }

    public function test_payload_xss_pada_pencarian_buku_tidak_tereksekusi(): void
    {
        $response = $this->get('/perpus/peminjaman?q=' . urlencode('<script>alert(1)</script>'));

        $response->assertStatus(200);
        $response->assertDontSee('<script>alert(1)</script>', false);
        $response->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_judul_buku_berisi_html_tetap_aman_di_halaman_peminjaman(): void
    {
        Buku::create(['kode_buku' => 'XSS-1', 'judul_buku' => '<b onmouseover=alert(1)>Buku</b>', 'penulis' => 'Uji', 'stok' => 1]);

        $response = $this->get('/perpus/peminjaman');

        $response->assertDontSee('<b onmouseover=alert(1)>', false);
        $response->assertSee('&lt;b onmouseover=alert(1)&gt;', false);
    }

    // ===== ANTI-SQL INJECTION =====

    public function test_payload_or_1_1_pada_pencarian_anggota_tidak_membocorkan_data(): void
    {
        $response = $this->get('/lab-keamanan?q=' . urlencode("' OR '1'='1"));

        $response->assertStatus(200);
        $response->assertSee('Data tidak ditemukan');
        $response->assertDontSee('rizky@kampus.ac.id');
    }

    public function test_payload_union_select_pada_pencarian_buku_tidak_membocorkan_data(): void
    {
        Buku::create(['kode_buku' => 'BK001', 'judul_buku' => 'Pemrograman Web', 'penulis' => 'Septa', 'stok' => 3]);

        $response = $this->get('/perpus/peminjaman?q=' . urlencode("' UNION SELECT 1,2,3 -- "));

        $response->assertStatus(200);
        $response->assertSee('Buku tidak ditemukan.');
        $response->assertDontSee('Pemrograman Web');
    }

    public function test_payload_or_1_1_pada_pencarian_buku_tidak_membocorkan_data(): void
    {
        Buku::create(['kode_buku' => 'BK001', 'judul_buku' => 'Pemrograman Web', 'penulis' => 'Septa', 'stok' => 3]);

        $response = $this->get('/perpus/peminjaman?q=' . urlencode("' OR '1'='1"));

        $response->assertStatus(200);
        $response->assertDontSee('Pemrograman Web');
    }

    public function test_injeksi_pada_parameter_sort_kembali_ke_kolom_whitelist(): void
    {
        $this->get('/lab-keamanan?sort=' . urlencode('id;DROP TABLE anggotas'))->assertStatus(200);
        $this->get('/perpus/peminjaman?sort=' . urlencode('stok;DROP TABLE bukus'))->assertStatus(200);

        // Tabel tetap ada dan bisa dipakai
        $this->assertDatabaseCount('anggotas', 3);
        Buku::create(['kode_buku' => 'BK009', 'judul_buku' => 'Tes', 'penulis' => 'Uji', 'stok' => 1]);
        $this->assertDatabaseHas('bukus', ['kode_buku' => 'BK009']);
    }

    public function test_payload_sqli_pada_form_login_gagal_masuk(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@kampus.ac.id', 'password' => Hash::make('rahasia123'), 'role' => 'admin']);

        $response = $this->post('/login', [
            'email' => "admin@kampus.ac.id' OR '1'='1' -- ",
            'password' => "' OR '1'='1",
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    // ===== PERTAHANAN PENDUKUNG =====

    public function test_cookie_sesi_http_only_aktif(): void
    {
        $this->assertTrue(config('session.http_only'));
    }

    public function test_mass_assignment_role_tidak_bisa_disusupkan_lewat_komentar(): void
    {
        $this->post('/lab-keamanan/komentar', [
            'pengirim' => 'Uji',
            'isi_komentar' => 'Halo',
            'id' => 999,
            'role' => 'admin',
        ]);

        $this->assertDatabaseMissing('komentars', ['id' => 999]);
        $this->assertDatabaseHas('komentars', ['pengirim' => 'Uji']);
    }
}
