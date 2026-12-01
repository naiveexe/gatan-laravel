<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Peminjaman Buku E-Perpustakaan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 30px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { color: #2c3e50; margin-top: 0; border-bottom: 2px solid #8e44ad; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: white; }
        .btn { padding: 6px 12px; background: #27ae60; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; margin-right: 5px; }
        .btn-debug { background: #8e44ad; }
        .stok-habis { color: #e74c3c; font-weight: bold; }
        .nav { margin-top: 20px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Sistem Peminjaman Buku E-Perpustakaan</h2>
        <p>Pilih buku yang ingin dipinjam. Data buku diambil dari tabel <b>bukus</b> (dikelola lewat halaman Katalog API).</p>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bukus as $buku)
                <tr>
                    <td><b>{{ $buku->kode_buku }}</b></td>
                    <td>{{ $buku->judul_buku }}</td>
                    <td>{{ $buku->penulis }}</td>
                    <td>
                        @if ($buku->stok <= 0)
                            <span class="stok-habis">Habis</span>
                        @else
                            {{ $buku->stok }} buku
                        @endif
                    </td>
                    <td>
                        <a href="{{ url('/perpus/peminjaman/' . $buku->id) }}" class="btn">Pinjam</a>
                        <a href="{{ url('/perpus/peminjaman/' . $buku->id . '?debug=1') }}" class="btn btn-debug">Debug dd()</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">Belum ada buku. Tambahkan dulu lewat <a href="{{ url('/perpus/katalog-api') }}">Katalog API</a>.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <p class="nav">
            <a href="{{ url('/perpus/katalog-api') }}">Kelola Katalog Buku (API)</a> |
            <a href="{{ url('/perpus/laporan') }}">Laporan Stok Buku</a> |
            <b>Uji Error 404:</b> <a href="{{ url('/perpus/peminjaman/99999') }}">Buka buku dengan ID palsu (99999)</a>
        </p>
    </div>
</body>
</html>
