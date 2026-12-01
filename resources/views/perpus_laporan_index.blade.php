<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Stok Buku E-Perpustakaan</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 30px; color: #333; }
        .container { max-width: 960px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 3px solid #8e44ad; padding-bottom: 10px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #e9ecef; }
        select { padding: 8px 12px; border-radius: 5px; border: 1px solid #ccc; }
        .btn { padding: 8px 14px; border-radius: 5px; text-decoration: none; color: white; font-size: 13px; font-weight: bold; border: none; cursor: pointer; display: inline-block; }
        .btn-filter { background: #34495e; }
        .btn-pdf { background: #e74c3c; }
        .btn-preview { background: #e67e22; }
        .btn-excel { background: #27ae60; }
        .btn-print { background: #3498db; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 11px 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #2c3e50; color: white; }
        .text-center { text-align: center; }
        .badge { padding: 4px 9px; border-radius: 10px; color: white; font-size: 12px; font-weight: bold; }
        .bg-tersedia { background: #27ae60; }
        .bg-habis { background: #c0392b; }
        .summary-box { margin-top: 20px; padding: 15px; background: #f4ecf7; border-left: 5px solid #8e44ad; border-radius: 5px; line-height: 1.8; }
        .nav { margin-top: 18px; font-size: 14px; }

        /* Aturan khusus saat Cetak Langsung */
        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .container { box-shadow: none; max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Laporan Stok Buku E-Perpustakaan (Status: {{ $status_aktif }})</h2>

        <!-- Filter & tombol export (disembunyikan saat print) -->
        <div class="toolbar no-print">
            <form method="GET" action="{{ url('/perpus/laporan') }}">
                <label><b>Filter Status Stok:</b></label>
                <select name="status">
                    <option value="Semua" {{ $status_aktif == 'Semua' ? 'selected' : '' }}>Semua Buku</option>
                    <option value="Tersedia" {{ $status_aktif == 'Tersedia' ? 'selected' : '' }}>Stok Tersedia</option>
                    <option value="Habis" {{ $status_aktif == 'Habis' ? 'selected' : '' }}>Stok Habis</option>
                </select>
                <button type="submit" class="btn btn-filter">Terapkan Filter</button>
            </form>

            <div>
                <a href="{{ url('/perpus/laporan/pdf?status=' . $status_aktif . '&mode=stream') }}" target="_blank" class="btn btn-preview">Preview PDF</a>
                <a href="{{ url('/perpus/laporan/pdf?status=' . $status_aktif . '&mode=download') }}" class="btn btn-pdf">Download PDF</a>
                <a href="{{ url('/perpus/laporan/excel?status=' . $status_aktif) }}" class="btn btn-excel">Export Excel (CSV)</a>
                <button onclick="window.print()" class="btn btn-print">Cetak Langsung</button>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th class="text-center">Stok</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bukus as $buku)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><b>{{ $buku->kode_buku }}</b></td>
                    <td>{{ $buku->judul_buku }}</td>
                    <td>{{ $buku->penulis }}</td>
                    <td class="text-center">{{ $buku->stok }}</td>
                    <td>
                        @if ($buku->stok > 0)
                            <span class="badge bg-tersedia">Tersedia</span>
                        @else
                            <span class="badge bg-habis">Habis</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data buku untuk filter ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="summary-box">
            <b>Jumlah Judul Buku:</b> {{ $rekap['jumlah_judul'] }} judul <br>
            <b>Total Stok:</b> {{ $rekap['total_stok'] }} buku <br>
            <b>Judul Tersedia:</b> {{ $rekap['judul_tersedia'] }} judul &nbsp;|&nbsp;
            <b>Judul Stok Habis:</b> {{ $rekap['judul_habis'] }} judul
        </div>

        <p class="nav no-print">
            <a href="{{ url('/perpus/peminjaman') }}">&laquo; Halaman Peminjaman</a> |
            <a href="{{ url('/perpus/katalog-api') }}">Kelola Katalog Buku (API)</a>
        </p>
    </div>
</body>
</html>
