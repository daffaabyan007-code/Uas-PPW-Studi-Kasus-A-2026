<?php
include 'koneksi.php';

// Menghitung statistik untuk Dashboard
$query_total = mysqli_query($koneksi, "SELECT SUM(jumlah) as total FROM inventaris");
$total_barang = mysqli_fetch_assoc($query_total)['total'] ?? 0;

$query_baik = mysqli_query($koneksi, "SELECT SUM(jumlah) as baik FROM inventaris WHERE kondisi = 'Baik'");
$total_baik = mysqli_fetch_assoc($query_baik)['baik'] ?? 0;

$query_rusak = mysqli_query($koneksi, "SELECT SUM(jumlah) as rusak FROM inventaris WHERE kondisi = 'Rusak'");
$total_rusak = mysqli_fetch_assoc($query_rusak)['rusak'] ?? 0;

// LOGIKA MENGUBAH ANGKA MENJADI TULISAN
// Jika nilainya lebih dari 0, tambahkan kata "Unit". Jika 0, ubah menjadi tulisan "Kosong"
$teks_total_barang = ($total_barang > 0) ? $total_barang . " Unit" : "Kosong";
$teks_total_baik   = ($total_baik > 0)   ? $total_baik . " Unit"   : "Kosong";
$teks_total_rusak  = ($total_rusak > 0)  ? $total_rusak . " Unit"  : "Kosong";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Lab Komputer - STTI NIIT</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- HEADER -->
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fa-solid fa-computer"></i> Lab STTI NIIT</a>
        </div>
    </nav>

    <div class="container mb-5">
        <!-- Deskripsi Website -->
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="fw-bold">Sistem Manajemen Inventaris Laboratorium</h2>
                <p class="text-muted">Aplikasi berbasis web untuk mengelola, mencatat, dan memantau aset perangkat keras di Laboratorium Komputer STTI NIIT secara digital dan real-time.</p>
            </div>
        </div>

        <!-- Dashboard Cards (DIUBAH MENJADI TULISAN) -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card stat-card bg-primary text-white h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase mb-1">Total Inventaris</h6>
                            <!-- Menampilkan variabel teks yang sudah diformat -->
                            <h3 class="fw-bold mb-0"><?= $teks_total_barang ?></h3>
                        </div>
                        <i class="fa-solid fa-boxes-stacked card-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card bg-success text-white h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase mb-1">Kondisi Baik</h6>
                            <!-- Menampilkan variabel teks yang sudah diformat -->
                            <h3 class="fw-bold mb-0"><?= $teks_total_baik ?></h3>
                        </div>
                        <i class="fa-solid fa-check-circle card-icon"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card bg-danger text-white h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title text-uppercase mb-1">Kondisi Rusak</h6>
                            <!-- Menampilkan variabel teks yang sudah diformat -->
                            <h3 class="fw-bold mb-0"><?= $teks_total_rusak ?></h3>
                        </div>
                        <i class="fa-solid fa-triangle-exclamation card-icon"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Data Inventaris (READ) -->
        <div class="table-container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Daftar Inventaris</h4>
                <a href="tambah.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah Data</a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Kondisi</th>
                            <th>Lokasi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $data = mysqli_query($koneksi, "SELECT * FROM inventaris ORDER BY id DESC");
                        
                        // Cek apakah tabel kosong
                        if(mysqli_num_rows($data) > 0) {
                            while($row = mysqli_fetch_array($data)){
                                $badge_color = '';
                                if($row['kondisi'] == 'Baik') $badge_color = 'bg-success';
                                else if($row['kondisi'] == 'Rusak') $badge_color = 'bg-danger';
                                else $badge_color = 'bg-warning text-dark';
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><span class="badge bg-secondary"><?= $row['kode_inventaris'] ?></span></td>
                            <td class="fw-bold"><?= $row['nama_barang'] ?></td>
                            <td><?= $row['kategori'] ?></td>
                            <td><?= $row['jumlah'] ?> Unit</td>
                            <td><span class="badge <?= $badge_color ?>"><?= $row['kondisi'] ?></span></td>
                            <td><?= $row['lokasi'] ?></td>
                            <td class="text-center">
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-pen"></i></a>
                                <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php 
                            }
                        } else {
                            // Jika data kosong, tampilkan pesan di dalam tabel
                            echo "<tr><td colspan='8' class='text-center text-muted py-4'>Belum ada data inventaris.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Laboratorium Komputer STTI NIIT. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>