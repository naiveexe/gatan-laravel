<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemrograman Web 2</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; margin: 0; padding: 30px; color: #333; }
        .container { max-width: 850px; margin: auto; background: #fff; padding: 25px 30px; border: 1px solid #ddd; }
        h2 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; font-size: 14px; }
        th { background: #e9e9e9; }
        td a { color: #0066cc; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Pemrograman Web 2</h2>
        <p>Daftar latihan dan tugas pertemuan 13 sampai 19.</p>

        <table>
            <tr>
                <th>Pertemuan</th>
                <th>Materi</th>
                <th>Latihan</th>
                <th>Tugas</th>
            </tr>
            <tr>
                <td>13</td>
                <td>MVC pada Laravel</td>
                <td><a href="{{ url('/matakuliah') }}">Katalog Mata Kuliah</a></td>
                <td><a href="{{ url('/laboratorium') }}">Direktori Laboratorium</a></td>
            </tr>
            <tr>
                <td>14</td>
                <td>Autentikasi &amp; Otorisasi</td>
                <td><a href="{{ url('/register') }}">Portal Akademik</a></td>
                <td><a href="{{ url('/perpus/register') }}">Login E-Perpustakaan</a></td>
            </tr>
            <tr>
                <td>15</td>
                <td>RESTful API</td>
                <td><a href="{{ url('/client-mahasiswa') }}">API Mahasiswa</a></td>
                <td><a href="{{ url('/perpus/katalog-api') }}">Katalog Buku</a></td>
            </tr>
            <tr>
                <td>16</td>
                <td>Testing &amp; Debugging</td>
                <td><a href="{{ url('/uji-nilai') }}">Kalkulator IP</a></td>
                <td><a href="{{ url('/perpus/peminjaman') }}">Peminjaman Buku</a></td>
            </tr>
            <tr>
                <td>17</td>
                <td>Laporan PDF &amp; Excel</td>
                <td><a href="{{ url('/laporan') }}">Laporan Kas</a></td>
                <td><a href="{{ url('/perpus/laporan') }}">Laporan Stok Buku</a></td>
            </tr>
            <tr>
                <td>18</td>
                <td>Git &amp; GitHub</td>
                <td colspan="2">-</td>
            </tr>
            <tr>
                <td>19</td>
                <td>Keamanan Web (XSS &amp; SQL Injection)</td>
                <td><a href="{{ url('/lab-keamanan') }}">Lab Keamanan</a></td>
                <td><a href="{{ url('/perpus/peminjaman') }}">Pencarian Buku</a></td>
            </tr>
        </table>
    </div>
</body>
</html>
