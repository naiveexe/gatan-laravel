<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Buku E-Perpustakaan (RESTful API)</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .card { max-width: 900px; margin: auto; background: white; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .header-row { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 12px; }
        h2 { margin: 0; color: #2c3e50; }
        .badge-status { background: #27ae60; color: white; padding: 6px 14px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .alert { display: none; padding: 10px 14px; border-radius: 5px; font-size: 13px; margin-top: 15px; }
        .alert-sukses { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .form-row { display: flex; gap: 10px; margin-top: 18px; }
        .form-row input { flex: 1; padding: 9px; border: 1px solid #ccc; border-radius: 5px; }
        .btn-simpan { background: #3498db; color: white; border: none; padding: 9px 18px; border-radius: 5px; font-weight: bold; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th { background: #2c3e50; color: white; text-align: left; padding: 10px; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        .btn-hapus { background: #e74c3c; color: white; border: none; padding: 6px 12px; border-radius: 4px; font-size: 12px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header-row">
            <h2>Katalog Buku E-Perpustakaan Kampus</h2>
            <a href="{{ url('/perpus/peminjaman') }}">Ke Halaman Peminjaman</a>
            <span class="badge-status" id="indikatorApi">API STATUS: -</span>
        </div>

        <div id="kotakPesan" class="alert"></div>

        <!-- Form Input untuk Mengirim Request POST ke /api/buku -->
        <form id="formApiBuku" class="form-row">
            <input type="text" id="kode_buku" placeholder="Kode Buku (Contoh: BK001)" required>
            <input type="text" id="judul_buku" placeholder="Judul Buku" required>
            <input type="text" id="penulis" placeholder="Penulis" required>
            <input type="number" min="0" id="stok" placeholder="Stok" required>
            <button type="submit" class="btn-simpan">+ Simpan ke API</button>
        </form>

        <!-- Tabel yang Diisi Otomatis dari Response JSON GET /api/buku -->
        <table>
            <thead>
                <tr>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th>Aksi API</th>
                </tr>
            </thead>
            <tbody id="tabelBodyApi">
                <tr><td colspan="5">Memuat data dari endpoint /api/buku...</td></tr>
            </tbody>
        </table>
    </div>

    <script>
        const API_URL = '/api/buku';

        function tampilkanPesan(teks, sukses = true) {
            const box = document.getElementById('kotakPesan');
            box.style.display = 'block';
            box.className = 'alert ' + (sukses ? 'alert-sukses' : 'alert-error');
            box.innerText = (sukses ? '✓ ' : '✗ ') + teks;
        }

        // Perbaikan bug: escape teks dari API agar tidak dieksekusi sebagai HTML (XSS)
        function esc(teks) {
            const div = document.createElement('div');
            div.innerText = teks;
            return div.innerHTML;
        }

        function setIndikator(res) {
            const el = document.getElementById('indikatorApi');
            el.innerText = 'API STATUS: ' + res.status + ' ' + res.statusText;
            el.style.background = res.ok ? '#27ae60' : '#e74c3c';
        }

        // 1. Mengkonsumsi Endpoint GET /api/buku
        async function muatDataDariApi() {
            const res = await fetch(API_URL, { headers: { 'Accept': 'application/json' } });
            setIndikator(res);
            const json = await res.json();
            const tbody = document.getElementById('tabelBodyApi');
            tbody.innerHTML = '';

            if (json.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5">Belum ada data buku di dalam API.</td></tr>';
                return;
            }
            json.data.forEach(buku => {
                tbody.innerHTML += `
                    <tr>
                        <td>${esc(buku.kode_buku)}</td>
                        <td>${esc(buku.judul_buku)}</td>
                        <td>${esc(buku.penulis)}</td>
                        <td>${esc(buku.stok)}</td>
                        <td>
                            <button class="btn-hapus" onclick="hapusViaApi(${buku.id})">Hapus (DELETE)</button>
                        </td>
                    </tr>
                `;
            });
        }

        // 2. Mengkonsumsi Endpoint POST /api/buku
        document.getElementById('formApiBuku').addEventListener('submit', async function(e) {
            e.preventDefault();
            const payload = {
                kode_buku: document.getElementById('kode_buku').value,
                judul_buku: document.getElementById('judul_buku').value,
                penulis: document.getElementById('penulis').value,
                stok: document.getElementById('stok').value
            };

            const res = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });
            setIndikator(res);
            const json = await res.json();

            if (res.status === 201) {
                tampilkanPesan(json.pesan, true);
                this.reset();
                muatDataDariApi();
            } else {
                let detail = json.errors ? ' ' + Object.values(json.errors).flat().join(' ') : '';
                tampilkanPesan(json.pesan + detail, false);
            }
        });

        // 3. Mengkonsumsi Endpoint DELETE /api/buku/{id}
        async function hapusViaApi(id) {
            const res = await fetch(`${API_URL}/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json' }
            });
            const json = await res.json();
            tampilkanPesan(json.pesan, res.ok);
            muatDataDariApi();
        }

        // Panggil fungsi GET saat halaman pertama kali dibuka
        muatDataDariApi();
    </script>
</body>
</html>
