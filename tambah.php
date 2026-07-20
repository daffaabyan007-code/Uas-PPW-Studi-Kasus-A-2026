<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $kode    = $_POST['kode_inventaris'];
    $nama    = $_POST['nama_barang'];
    $kat     = $_POST['kategori'];
    $jumlah  = $_POST['jumlah'];
    $kondisi = $_POST['kondisi'];
    $lokasi  = $_POST['lokasi'];

    $query = mysqli_query($koneksi, "INSERT INTO inventaris (kode_inventaris, nama_barang, kategori, jumlah, kondisi, lokasi) VALUES ('$kode', '$nama', '$kat', '$jumlah', '$kondisi', '$lokasi')");

    if ($query) {
        header("Location: index.php");
    } else {
        echo "<script>alert('Gagal menambah data!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">Lab STTI NIIT</a>
        </div>
    </nav>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="table-container">
                    <h4 class="mb-4">Tambah Data Inventaris</h4>
                    <form method="POST" action="">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Kode Inventaris</label>
                                <input type="text" name="kode_inventaris" class="form-control" required placeholder="Contoh: PC-001">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Barang</label>
                                <input type="text" name="nama_barang" class="form-control" required placeholder="Contoh: Monitor Samsung 24 Inch">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Kategori</label>
                                <select name="kategori" class="form-select" required>
                                    <option value="" hidden>Pilih Kategori</option>
                                    <option value="Komputer/PC">Komputer/PC</option>
                                    <option value="Monitor">Monitor</option>
                                    <option value="Aksesoris (Keyboard/Mouse)">Aksesoris (Keyboard/Mouse)</option>
                                    <option value="Proyektor">Proyektor</option>
                                    <option value="Printer">Printer</option>
                                    <option value="Jaringan">Jaringan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jumlah Barang</label>
                                <input type="number" name="jumlah" class="form-control" required min="1">
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Kondisi</label>
                                <select name="kondisi" class="form-select" required>
                                    <option value="Baik">Baik</option>
                                    <option value="Rusak">Rusak</option>
                                    <option value="Perbaikan">Perbaikan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Lokasi Penyimpanan</label>
                                <input type="text" name="lokasi" class="form-control" required placeholder="Contoh: Lab Komputer A">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>