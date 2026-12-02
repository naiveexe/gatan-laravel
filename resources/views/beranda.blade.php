<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemrograman Web 2 — Jurnal Praktikum Laravel</title>
    <style>
        :root {
            --bg: #0e1116;
            --panel: #161b22;
            --garis: #262d36;
            --teks: #e6edf3;
            --redup: #8b949e;
            --aksen: #f5a524;
            --latihan: #4cc9f0;
            --tugas: #7ee787;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: var(--teks); font-family: 'Segoe UI', system-ui, sans-serif; }
        a { color: inherit; text-decoration: none; }

        .wrap { max-width: 980px; margin: auto; padding: 56px 28px 80px; }

        /* HERO */
        .tag { font-family: Consolas, 'Courier New', monospace; font-size: 13px; color: var(--aksen); letter-spacing: 2px; text-transform: uppercase; }
        h1 { font-size: 46px; line-height: 1.1; margin: 12px 0 14px; font-weight: 800; letter-spacing: -1px; }
        h1 span { color: var(--aksen); }
        .lead { color: var(--redup); font-size: 17px; max-width: 640px; line-height: 1.6; margin: 0; }
        .statistik { display: flex; gap: 28px; margin-top: 30px; flex-wrap: wrap; }
        .statistik div { border-left: 3px solid var(--aksen); padding-left: 12px; }
        .statistik b { display: block; font-size: 26px; }
        .statistik small { color: var(--redup); font-size: 13px; }

        .legenda { display: flex; gap: 18px; margin: 48px 0 18px; font-size: 13px; color: var(--redup); }
        .legenda i { display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 6px; }

        /* TIMELINE */
        .timeline { position: relative; }
        .timeline::before { content: ""; position: absolute; left: 31px; top: 0; bottom: 0; width: 2px; background: var(--garis); }
        .item { position: relative; display: grid; grid-template-columns: 64px 1fr; gap: 22px; margin-bottom: 18px; }
        .nomor { width: 64px; height: 64px; border-radius: 16px; background: var(--panel); border: 2px solid var(--garis); display: flex; align-items: center; justify-content: center; font-family: Consolas, monospace; font-size: 22px; font-weight: bold; color: var(--aksen); position: relative; z-index: 1; transition: .2s; }
        .isi { background: var(--panel); border: 1px solid var(--garis); border-radius: 14px; padding: 18px 22px; transition: .2s; }
        .item:hover .nomor { background: var(--aksen); color: var(--bg); border-color: var(--aksen); }
        .item:hover .isi { border-color: #3a4350; transform: translateX(4px); }
        .isi h2 { margin: 0; font-size: 19px; }
        .isi p { margin: 4px 0 14px; color: var(--redup); font-size: 14px; }
        .tautan { display: flex; flex-wrap: wrap; gap: 10px; }
        .tautan a { display: inline-flex; align-items: center; gap: 8px; padding: 8px 14px; border-radius: 10px; background: #0d1117; border: 1px solid var(--garis); font-size: 14px; transition: .15s; }
        .tautan a:hover { border-color: currentColor; }
        .tautan a.lat { color: var(--latihan); }
        .tautan a.tgs { color: var(--tugas); }
        .tautan a em { font-style: normal; font-size: 11px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; opacity: .8; }
        .tautan a span { color: var(--teks); }
        .api { font-family: Consolas, monospace; font-size: 12px; color: var(--redup); margin-left: 4px; }
        .catatan { font-size: 14px; color: var(--redup); }
        .catatan code { font-family: Consolas, monospace; color: var(--aksen); }

        footer { margin-top: 50px; padding-top: 20px; border-top: 1px solid var(--garis); color: var(--redup); font-size: 13px; font-family: Consolas, monospace; }

        @media (max-width: 600px) {
            h1 { font-size: 34px; }
            .item { grid-template-columns: 48px 1fr; gap: 14px; }
            .nomor { width: 48px; height: 48px; font-size: 17px; border-radius: 12px; }
            .timeline::before { left: 23px; }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="tag">// jurnal praktikum</div>
        <h1>Pemrograman Web 2<br>dengan <span>Laravel</span></h1>
        <p class="lead">Satu proyek yang tumbuh dari pertemuan ke pertemuan, mulai dari pola MVC hingga audit keamanan aplikasi.</p>

        <div class="statistik">
            <div><b>7</b><small>pertemuan</small></div>
            <div><b>12</b><small>modul latihan &amp; tugas</small></div>
            <div><b>2</b><small>RESTful API</small></div>
            <div><b>27</b><small>tes otomatis</small></div>
        </div>

        <div class="legenda">
            <span><i style="background: var(--latihan);"></i>Latihan</span>
            <span><i style="background: var(--tugas);"></i>Tugas</span>
        </div>

        <div class="timeline">
            <div class="item">
                <div class="nomor">13</div>
                <div class="isi">
                    <h2>Konsep MVC pada Laravel</h2>
                    <p>Model, View, dan Controller dengan data statis.</p>
                    <div class="tautan">
                        <a class="lat" href="{{ url('/matakuliah') }}"><em>Latihan</em><span>Katalog Mata Kuliah</span></a>
                        <a class="tgs" href="{{ url('/laboratorium') }}"><em>Tugas</em><span>Direktori Laboratorium</span></a>
                    </div>
                </div>
            </div>

            <div class="item">
                <div class="nomor">14</div>
                <div class="isi">
                    <h2>Autentikasi &amp; Otorisasi</h2>
                    <p>Registrasi, login, hashing password, dan middleware role.</p>
                    <div class="tautan">
                        <a class="lat" href="{{ url('/register') }}"><em>Latihan</em><span>Portal Akademik Multi-Role</span></a>
                        <a class="tgs" href="{{ url('/perpus/register') }}"><em>Tugas</em><span>Hak Akses E-Perpustakaan</span></a>
                    </div>
                </div>
            </div>

            <div class="item">
                <div class="nomor">15</div>
                <div class="isi">
                    <h2>RESTful API</h2>
                    <p>Endpoint CRUD berformat JSON dan halaman konsumen dengan Fetch API.</p>
                    <div class="tautan">
                        <a class="lat" href="{{ url('/client-mahasiswa') }}"><em>Latihan</em><span>API Mahasiswa</span><code class="api">/api/mahasiswa</code></a>
                        <a class="tgs" href="{{ url('/perpus/katalog-api') }}"><em>Tugas</em><span>Katalog Buku</span><code class="api">/api/buku</code></a>
                    </div>
                </div>
            </div>

            <div class="item">
                <div class="nomor">16</div>
                <div class="isi">
                    <h2>Pengujian &amp; Debugging</h2>
                    <p>Error handling try-catch, halaman 404 kustom, dan automated testing.</p>
                    <div class="tautan">
                        <a class="lat" href="{{ url('/uji-nilai') }}"><em>Latihan</em><span>Kalkulator IP</span></a>
                        <a class="tgs" href="{{ url('/perpus/peminjaman') }}"><em>Tugas</em><span>Peminjaman Buku</span></a>
                    </div>
                </div>
            </div>

            <div class="item">
                <div class="nomor">17</div>
                <div class="isi">
                    <h2>Laporan</h2>
                    <p>Filter data, export PDF (DomPDF), Excel/CSV, dan cetak langsung.</p>
                    <div class="tautan">
                        <a class="lat" href="{{ url('/laporan') }}"><em>Latihan</em><span>Laporan Kas Himpunan</span></a>
                        <a class="tgs" href="{{ url('/perpus/laporan') }}"><em>Tugas</em><span>Laporan Stok Buku</span></a>
                    </div>
                </div>
            </div>

            <div class="item">
                <div class="nomor">18</div>
                <div class="isi">
                    <h2>Version Control (Git &amp; GitHub)</h2>
                    <p class="catatan">Proyek ini dikelola dengan <code>git</code>: branch fitur, merge ke <code>main</code>, lalu push ke GitHub.</p>
                </div>
            </div>

            <div class="item">
                <div class="nomor">19</div>
                <div class="isi">
                    <h2>Keamanan Web: XSS &amp; SQL Injection</h2>
                    <p>Blade auto-escaping, parameter binding, whitelist, dan CSRF.</p>
                    <div class="tautan">
                        <a class="lat" href="{{ url('/lab-keamanan') }}"><em>Latihan</em><span>Lab Uji Keamanan</span></a>
                        <a class="tgs" href="{{ url('/perpus/peminjaman') }}"><em>Tugas</em><span>Audit Pencarian Buku</span></a>
                    </div>
                </div>
            </div>
        </div>

        <footer>$ php artisan serve — Pemrograman Web 2</footer>
    </div>
</body>
</html>
