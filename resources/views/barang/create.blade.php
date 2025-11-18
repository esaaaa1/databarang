<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 1rem;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.08);
        }
        .btn-back {
            background-color: #6c757d;
            color: white;
        }
        .btn-back:hover {
            background-color: #5a6268;
        }
    </style>
</head>

<body>
<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary">➕ Tambah Barang Baru</h2>
        <p class="text-secondary">Masukkan detail barang untuk menambah data ke daftar toko.</p>
    </div>

    <div class="card p-4 col-lg-8 mx-auto">
        <form action="{{ route('barang.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="kode_barang" class="form-label fw-semibold">Kode Barang</label>
                <input type="text" name="kode_barang" class="form-control" id="kode_barang" placeholder="Contoh: BRG011" required>
            </div>

            <div class="mb-3">
                <label for="nama_barang" class="form-label fw-semibold">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" id="nama_barang" placeholder="Contoh: Susu Frisian Flag 1L" required>
            </div>

            <div class="mb-3">
                <label for="kategori" class="form-label fw-semibold">Kategori</label>
                <select name="kategori" id="kategori" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Sembako">Sembako</option>
                    <option value="Makanan Instan">Makanan Instan</option>
                    <option value="Minuman">Minuman</option>
                    <option value="Perawatan Diri">Perawatan Diri</option>
                    <option value="Kebutuhan Rumah Tangga">Kebutuhan Rumah Tangga</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="stok" class="form-label fw-semibold">Stok</label>
                <input type="number" name="stok" class="form-control" id="stok" placeholder="Jumlah stok barang" min="0" required>
            </div>

            <div class="mb-3">
                <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" id="harga" placeholder="Contoh: 15000" required>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('barang.index') }}" class="btn btn-back px-4">⬅️ Kembali</a>
                <button type="submit" class="btn btn-success px-4">💾 Simpan Barang</button>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
