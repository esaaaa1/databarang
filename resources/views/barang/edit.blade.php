<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border: none;
            border-radius: 1rem;
        }
        .form-control, .form-select {
            border-radius: 0.5rem;
        }
        .btn-lg {
            font-weight: 600;
            border-radius: 0.5rem;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h3 class="text-center text-warning mb-4 fw-bold">✏️ Edit Data Barang</h3>

    <div class="card shadow-lg">
        <div class="card-body p-4">
            <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Kode Barang -->
                <div class="mb-3">
                    <label for="kode_barang" class="form-label fw-semibold">Kode Barang</label>
                    <input type="text" name="kode_barang" id="kode_barang"
                        class="form-control form-control-lg"
                        value="{{ old('kode_barang', $barang->kode_barang) }}" required>
                </div>

                <!-- Nama Barang -->
                <div class="mb-3">
                    <label for="nama_barang" class="form-label fw-semibold">Nama Barang</label>
                    <input type="text" name="nama_barang" id="nama_barang"
                        class="form-control form-control-lg"
                        value="{{ old('nama_barang', $barang->nama_barang) }}" required>
                </div>

                <!-- Kategori -->
                <div class="mb-3">
                    <label for="kategori" class="form-label fw-semibold">Kategori</label>
                    <select name="kategori" id="kategori" class="form-select form-select-lg" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Makanan" {{ $barang->kategori == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                        <option value="Minuman" {{ $barang->kategori == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                        <option value="Perlengkapan Mandi" {{ $barang->kategori == 'Perlengkapan Mandi' ? 'selected' : '' }}>Perlengkapan Mandi</option>
                        <option value="Kebutuhan Rumah Tangga" {{ $barang->kategori == 'Kebutuhan Rumah Tangga' ? 'selected' : '' }}>Kebutuhan Rumah Tangga</option>
                        <option value="Lainnya" {{ $barang->kategori == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <!-- Stok -->
                <div class="mb-3">
                    <label for="stok" class="form-label fw-semibold">Stok</label>
                    <input type="number" name="stok" id="stok"
                        class="form-control form-control-lg"
                        value="{{ old('stok', $barang->stok) }}" required>
                </div>

                <!-- Harga -->
                <div class="mb-3">
                    <label for="harga" class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number" name="harga" id="harga"
                        class="form-control form-control-lg"
                        value="{{ old('harga', $barang->harga) }}" required>
                </div>

                <!-- Tombol -->
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary btn-lg px-4">
                        ← Kembali
                    </a>
                    <button type="submit" class="btn btn-warning text-white btn-lg px-4">
                        💾 Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
