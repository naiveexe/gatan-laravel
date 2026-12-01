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
        .cari { display: flex; gap: 8px; margin-top: 10px; }
        .cari input, .cari select { padding: 8px; border: 1px solid #ccc; border-radius: 5px; }
        .cari input { flex: 1; }
        .cari button { background: #2c3e50; color: white; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Sistem Peminjaman Buku E-Perpustakaan</h2>
        <p>Pilih buku yang ingin dipinjam. Data buku diambil dari tabel <b>bukus</b> (dikelola lewat halaman Katalog API).</p>

        <!-- [AUDIT KEAMANAN P19] Form pencarian aman: nilai input dicetak dengan Blade escaping agar anti-XSS -->
        <form method="GET" action="{{ url('/perpus/peminjaman') }}" class="cari">
            <input type="text" name="q" value="{{ $keyword }}" placeholder="Cari kode / judul / penulis buku">
            <select name="sort">
                <option value="kode_buku" {{ $sort === 'kode_buku' ? 'selected' : '' }}>Urutkan: Kode</option>
                <option value="judul_buku" {{ $sort === 'judul_buku' ? 'selected' : '' }}>Urutkan: Judul</option>
                <option value="penulis" {{ $sort === 'penulis' ? 'selected' : '' }}>Urutkan: Penulis</option>
                <option value="stok" {{ $sort === 'stok' ? 'selected' : '' }}>Urutkan: Stok</option>
            </select>
            <button type="submit">Cari</button>
        </form>

        @if (!empty($keyword))
            <p>Hasil pencarian untuk: <b>{{ $keyword }}</b> ({{ $bukus->count() }} buku)</p>
        @endif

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
                    <td colspan="5">
                        @if (!empty($keyword))
                            Buku tidak ditemukan.
                        @else
                            Belum ada buku. Tambahkan dulu lewat <a href="{{ url('/perpus/katalog-api') }}">Katalog API</a>.
                        @endif
                    </td>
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
