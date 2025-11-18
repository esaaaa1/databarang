<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Tambahan biar tampilan lebih elegan */
        .search-box {
            width: 300px;
            transition: all 0.3s ease;
        }
        .search-box:focus {
            width: 400px;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.4);
        }
        .btn-search {
            background-color: #0d6efd;
            color: white;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-search:hover {
            background-color: #084298;
        }
        .btn-add {
            font-weight: 600;
        }
        @media (max-width: 768px) {
            .search-box {
                width: 100%;
            }
        }
    </style>
</head>

<body class="bg-light">

<div class="container mt-5">

    <!-- Judul Halaman -->
    <div class="text-center mb-4">
        <h1 class="fw-bold text-primary">📦 Daftar Barang Toko</h1>
        <p class="text-secondary">Data barang yang tersedia di toko kelontong Anda</p>
    </div>

    <!-- Tombol Tambah Barang + Search -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <a href="{{ route('barang.create') }}" class="btn btn-success btn-lg px-4 shadow-sm btn-add">
            ➕ Tambah Barang
        </a>
        <div class="d-flex align-items-center">
            <input type="text" id="searchInput" class="form-control form-control-lg me-2 search-box" placeholder="🔍 Cari nama atau kategori...">
            <button class="btn btn-search btn-lg" type="button" onclick="searchTable()">Cari</button>
        </div>
    </div>

    <!-- Card Data Barang -->
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white text-center rounded-top-4">
            <h4 class="mb-0">Tabel Data Barang</h4>
        </div>

        <div class="card-body">
            <table class="table table-striped table-hover align-middle text-center" id="barangTable">
                <thead class="table-primary">
                    <tr>
                        <th scope="col">Kode Barang</th>
                        <th scope="col">Nama Barang</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($barang as $b)
                    <tr>
                        <td>{{ $b->kode_barang }}</td>
                        <td>{{ $b->nama_barang }}</td>
                        <td>{{ $b->kategori }}</td>
                        <td>{{ $b->stok }}</td>
                        <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                        <td>
                            <!-- Tombol Edit -->
                            <a href="{{ route('barang.edit', $b->id) }}" class="btn btn-warning btn-sm text-white px-3 me-2">
                                ✏️ Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('barang.destroy', $b->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm px-3">🗑️ Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>

<!-- Script Search -->
<script>
function searchTable() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let table = document.getElementById("barangTable");
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let nama = rows[i].getElementsByTagName("td")[1];
        let kategori = rows[i].getElementsByTagName("td")[2];
        if (nama || kategori) {
            let namaText = nama.textContent.toLowerCase();
            let kategoriText = kategori.textContent.toLowerCase();
            if (namaText.includes(input) || kategoriText.includes(input)) {
                rows[i].style.display = "";
            } else {
                rows[i].style.display = "none";
            }
        }
    }
}
</script>

</body>
</html>
