<?php
include 'koneksi.php';

$id = $_GET['id'];
$query_data = mysqli_query($koneksi, "SELECT * FROM inventaris WHERE id = '$id'");
$data = mysqli_fetch_assoc($query_data);

if (isset($_POST['update'])) {
    $kode    = $_POST['kode_inventaris'];
    $nama    = $_POST['nama_barang'];
    $kat     = $_POST['kategori'];
    $jumlah  = $_POST['jumlah'];
    $kondisi = $_POST['kondisi'];
    $lokasi  = $_POST['lokasi'];

    $query = mysqli_query($koneksi, "UPDATE inventaris SET kode_inventaris='$kode', nama_barang='$nama', kategori='$kat', jumlah='$jumlah', kondisi='$kondisi', lokasi='$lokasi' WHERE id='$id'");

    if ($query) {
        header("Location: index.php");
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Inventaris</title>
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
                    <h4 class="mb-4">Edit Data Inventaris</h4>
                    <form method="POST" action="">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Kode Inventaris</label>
                                <input type="text" name="kode_inventaris" class="form-control" value="<?= $data['kode_inventaris'] ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Barang</label>
                                <input type="text" name="nama_barang" class="form-control" value="<?= $data['nama_barang'] ?>" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Kategori</label>
                                <select name="kategori" class="form-select" required>
                                    <option value="Komputer/PC" <?= $data['kategori'] == 'Komputer/PC' ? 'selected' : '' ?>>Komputer/PC</option>
                                    <option value="Monitor" <?= $data['kategori'] == 'Monitor' ? 'selected' : '' ?>>Monitor</option>
                                    <option value="Aksesoris (Keyboard/Mouse)" <?= $data['kategori'] == 'Aksesoris (Keyboard/Mouse)' ? 'selected' : '' ?>>Aksesoris (Keyboard/Mouse)</option>
                                    <option value="Proyektor" <?= $data['kategori'] == 'Proyektor' ? 'selected' : '' ?>>Proyektor</option>
                                    <option value="Printer" <?= $data['kategori'] == 'Printer' ? 'selected' : '' ?>>Printer</option>
                                    <option value="Jaringan" <?= $data['kategori'] == 'Jaringan' ? 'selected' : '' ?>>Jaringan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jumlah Barang</label>
                                <input type="number" name="jumlah" class="form-control" value="<?= $data['jumlah'] ?>" required>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Kondisi</label>
                                <select name="kondisi" class="form-select" required>
                                    <option value="Baik" <?= $data['kondisi'] == 'Baik' ? 'selected' : '' ?>>Baik</option>
                                    <option value="Rusak" <?= $data['kondisi'] == 'Rusak' ? 'selected' : '' ?>>Rusak</option>
                                    <option value="Perbaikan" <?= $data['kondisi'] == 'Perbaikan' ? 'selected' : '' ?>>Perbaikan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Lokasi Penyimpanan</label>
                                <input type="text" name="lokasi" class="form-control" value="<?= $data['lokasi'] ?>" required>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">Batal</a>
                            <button type="submit" name="update" class="btn btn-success">Update Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>