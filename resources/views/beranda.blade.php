<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemrograman Web 2 - Kumpulan Latihan & Tugas</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; margin: 0; padding: 30px; color: #333; }
        .container { max-width: 950px; margin: auto; }
        h1 { color: #2c3e50; border-bottom: 3px solid #ff2d20; padding-bottom: 10px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(420px, 1fr)); gap: 18px; }
        .card { background: white; padding: 20px 22px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .card h2 { margin: 0 0 4px; font-size: 18px; color: #2c3e50; }
        .card .topik { color: #888; font-size: 13px; margin-bottom: 12px; }
        .label { display: inline-block; font-size: 11px; font-weight: bold; color: white; padding: 3px 8px; border-radius: 10px; margin-right: 6px; }
        .latihan { background: #3498db; }
        .tugas { background: #27ae60; }
        ul { list-style: none; padding: 0; margin: 0; }
        li { margin: 8px 0; font-size: 14px; }
        a { color: #2c3e50; }
        code { background: #f1f1f1; padding: 1px 5px; border-radius: 4px; font-size: 12px; }
        .subjudul { color: #666; margin-top: -8px; margin-bottom: 22px; }
        .card { border-top: 4px solid #ff2d20; transition: transform .15s; }
        .card:hover { transform: translateY(-3px); }
        footer { margin-top: 30px; padding: 15px 20px; background: #2c3e50; color: #ecf0f1; border-radius: 10px; font-size: 13px; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
        footer a { color: #ecf0f1; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Pemrograman Web 2 — Kumpulan Latihan & Tugas</h1>
        <p class="subjudul">Proyek Laravel gabungan Pertemuan 13 – 19 (MVC, Autentikasi, RESTful API, Testing, Laporan, Git, Keamanan Web)</p>

        <div class="grid">
            <div class="card">
                <h2>Pertemuan 13</h2>
                <div class="topik">Konsep MVC pada Laravel</div>
                <ul>
                    <li><span class="label latihan">Latihan</span><a href="{{ url('/matakuliah') }}">Katalog Mata Kuliah</a></li>
                    <li><span class="label tugas">Tugas</span><a href="{{ url('/laboratorium') }}">Direktori & Inventaris Laboratorium</a></li>
                </ul>
            </div>

            <div class="card">
                <h2>Pertemuan 14</h2>
                <div class="topik">Autentikasi & Otorisasi</div>
                <ul>
                    <li><span class="label latihan">Latihan</span><a href="{{ url('/register') }}">Portal Akademik Multi-Role</a></li>
                    <li><span class="label tugas">Tugas</span><a href="{{ url('/perpus/register') }}">Login & Hak Akses E-Perpustakaan</a></li>
                </ul>
            </div>

            <div class="card">
                <h2>Pertemuan 15</h2>
                <div class="topik">RESTful API</div>
                <ul>
                    <li><span class="label latihan">Latihan</span><a href="{{ url('/client-mahasiswa') }}">Portal Konsumen API Mahasiswa</a> · <code><a href="{{ url('/api/mahasiswa') }}">/api/mahasiswa</a></code></li>
                    <li><span class="label tugas">Tugas</span><a href="{{ url('/perpus/katalog-api') }}">Katalog Buku E-Perpustakaan</a> · <code><a href="{{ url('/api/buku') }}">/api/buku</a></code></li>
                </ul>
            </div>

            <div class="card">
                <h2>Pertemuan 16</h2>
                <div class="topik">Pengujian & Debugging</div>
                <ul>
                    <li><span class="label latihan">Latihan</span><a href="{{ url('/uji-nilai') }}">Kalkulator IP Mahasiswa</a></li>
                    <li><span class="label tugas">Tugas</span><a href="{{ url('/perpus/peminjaman') }}">Peminjaman Buku E-Perpustakaan</a></li>
                </ul>
            </div>

            <div class="card">
                <h2>Pertemuan 17</h2>
                <div class="topik">Laporan: Export PDF, Excel (CSV) & Cetak</div>
                <ul>
                    <li><span class="label latihan">Latihan</span><a href="{{ url('/laporan') }}">Laporan Kas Himpunan Mahasiswa</a></li>
                    <li><span class="label tugas">Tugas</span><a href="{{ url('/perpus/laporan') }}">Laporan Stok Buku E-Perpustakaan</a></li>
                </ul>
            </div>

            <div class="card">
                <h2>Pertemuan 19</h2>
                <div class="topik">Keamanan Web: XSS & SQL Injection</div>
                <ul>
                    <li><span class="label latihan">Latihan</span><a href="{{ url('/lab-keamanan') }}">Laboratorium Uji Keamanan Web</a></li>
                    <li><span class="label tugas">Tugas</span><a href="{{ url('/perpus/peminjaman') }}">Audit: Pencarian Buku Anti-SQLi & Anti-XSS</a></li>
                </ul>
            </div>
        </div>

        {{-- Footer identitas disembunyikan sementara. Hapus tanda komentar ini untuk menampilkannya lagi.
        <footer>
            <span>Dibuat oleh <b>Gatan</b> — NIM 231011401832 — 07TPLP015 Teknik Informatika</span>
            <span>Repositori: <a href="https://github.com/naiveexe/gatan-laravel" target="_blank">github.com/naiveexe/gatan-laravel</a></span>
        </footer>
        --}}
    </div>
</body>
</html>
