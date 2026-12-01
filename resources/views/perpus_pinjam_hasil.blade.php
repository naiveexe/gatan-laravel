<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peminjaman Buku - {{ $buku->judul_buku }}</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 40px; }
        .card { max-width: 560px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-sukses { background: #d4edda; color: #155724; border-left: 5px solid #28a745; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        form { margin-top: 20px; display: flex; gap: 10px; }
        input { flex: 1; padding: 9px; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #3498db; color: white; border: none; padding: 9px 18px; border-radius: 5px; font-weight: bold; cursor: pointer; }
        .btn { display: inline-block; margin-top: 20px; padding: 8px 16px; background: #2c3e50; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Form Peminjaman Buku</h2>

        @if ($pesan_error)
            <div class="alert-error">
                <b>Peringatan Sistem (Tertangkap Blok Try-Catch):</b><br>
                {{ $pesan_error }}
            </div>
        @endif

        @if ($pesan_sukses)
            <div class="alert-sukses">
                <b>{{ $pesan_sukses }}</b><br>
                Sisa stok sekarang: <b>{{ $sisa_stok }} buku</b>
            </div>
        @endif

        <p><b>Kode Buku:</b> {{ $buku->kode_buku }}</p>
        <p><b>Judul Buku:</b> {{ $buku->judul_buku }}</p>
        <p><b>Penulis:</b> {{ $buku->penulis }}</p>
        <p><b>Stok Tersedia:</b> {{ $sisa_stok }} buku</p>

        <form method="POST" action="{{ url('/perpus/peminjaman/' . $buku->id . '/pinjam') }}">
            @csrf
            <input type="number" name="jumlah" placeholder="Jumlah buku yang dipinjam">
            <button type="submit">Proses Pinjam</button>
        </form>

        <a href="{{ url('/perpus/peminjaman') }}" class="btn">&laquo; Kembali ke Daftar Buku</a>
    </div>
</body>
</html>
