<?php
// Pastikan session sudah start, tapi cek dulu biar tidak double start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah variabel base_url sudah ada, jika belum include koneksi
if (!isset($base_url)) {
    // Mencari file koneksi secara dinamis atau hardcode path relatif
    // Asumsi file ini dipanggil dari folder pages/xxx/index.php (naik 2 level)
    // Atau dari index.php utama (masuk folder config)
    
    // Cara paling aman untuk praktikum: Include relatif manual di setiap halaman
    // Tapi untuk header ini, kita asumsikan $base_url sudah tersedia dari file induk
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Sekolah</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="<?= $base_url; ?>assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-school me-2"></i> SISFO SEKOLAH
    </div>
    <ul class="nav flex-column mt-3">
        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url; ?>index.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        
        <li class="nav-header ps-4 text-white-50 text-uppercase small mt-3 mb-1" style="font-size: 0.75rem;">Data Master</li>
        
        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url; ?>pages/guru/index.php">
                <i class="fas fa-chalkboard-teacher"></i> Data Guru
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url; ?>pages/siswa/index.php">
                <i class="fas fa-user-graduate"></i> Data Siswa
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url; ?>pages/kelas/index.php">
                <i class="fas fa-chalkboard"></i> Data Kelas
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url; ?>pages/mapel/index.php">
                <i class="fas fa-book"></i> Mata Pelajaran
            </a>
        </li>
        
        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url; ?>pages/absensi/input.php">
                <i class="fas fa-calendar-check"></i> Absensi
            </a>
        </li>

        <li class="nav-header ps-4 text-white-50 text-uppercase small mt-3 mb-1" style="font-size: 0.75rem;">Kedisiplinan</li>
        
        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url; ?>pages/poin/tambah_pelanggaran.php">
                <i class="fas fa-exclamation-triangle"></i> Input Pelanggaran
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url; ?>pages/prestasi/tambah.php">
                <i class="fas fa-trophy"></i> Input Prestasi
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url; ?>pages/poin/riwayat.php">
                <i class="fas fa-history"></i> Riwayat Poin
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?= $base_url; ?>pages/prestasi/riwayat.php">
                <i class="fas fa-medal"></i> Prestasi Siswa
            </a>
        </li>

        
        <li class="nav-item mt-4">
            <a class="nav-link text-danger bg-white bg-opacity-10 mx-3 rounded" href="<?= $base_url; ?>auth/logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</div>

<div class="main-content">
    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow-sm rounded">
        <div class="container-fluid">
            <button class="btn btn-link text-primary"><i class="fas fa-bars"></i></button>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown no-arrow">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                        <span class="mr-2 d-none d-lg-inline text-gray-600 small fw-bold">
                            <?= $_SESSION['nama'] ?? 'User'; ?>
                        </span>
                        <img class="img-profile rounded-circle ms-2" src="https://ui-avatars.com/api/?name=<?= $_SESSION['nama'] ?? 'User'; ?>&background=4e73df&color=fff" width="35">
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    
    <div class="container-fluid">