<?php
// Pastikan koneksi database sudah ada
// (Jika file ini dipanggil dari index.php, variabel $koneksi otomatis tersedia)
if (!isset($koneksi)) {
    include '../config/koneksi.php';
}

// 1. Hitung Total Siswa Aktif
$query_siswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE status='aktif'");
$jml_siswa   = mysqli_num_rows($query_siswa);

// 2. Hitung Total Guru Aktif (User dengan role='guru')
$query_guru  = mysqli_query($koneksi, "SELECT * FROM users WHERE role='guru' AND status='aktif'");
$jml_guru    = mysqli_num_rows($query_guru);

// 3. Hitung Total Kelas Aktif
$query_kelas = mysqli_query($koneksi, "SELECT * FROM kelas WHERE status='aktif'");
$jml_kelas   = mysqli_num_rows($query_kelas);

// 4. Hitung Mata Pelajaran
$query_mapel = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran WHERE status='aktif'");
$jml_mapel   = mysqli_num_rows($query_mapel);
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h3 class="page-title text-dark fw-bold mb-0">Dashboard Overview</h3>
    <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-download fa-sm text-white-50"></i> Generate Report
    </a>
</div>

<div class="row">

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-start border-4 border-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                            Total Siswa</div>
                        <div class="h3 mb-0 fw-bold text-gray-800"><?= $jml_siswa; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-graduate fa-2x text-gray-300" style="color: #dddfeb;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-start border-4 border-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">
                            Total Guru</div>
                        <div class="h3 mb-0 fw-bold text-gray-800"><?= $jml_guru; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chalkboard-teacher fa-2x text-gray-300" style="color: #dddfeb;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-start border-4 border-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-info text-uppercase mb-1">Total Kelas
                        </div>
                        <div class="row no-gutters align-items-center">
                            <div class="col-auto">
                                <div class="h3 mb-0 mr-3 fw-bold text-gray-800"><?= $jml_kelas; ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chalkboard fa-2x text-gray-300" style="color: #dddfeb;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-start border-4 border-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                            Mata Pelajaran</div>
                        <div class="h3 mb-0 fw-bold text-gray-800"><?= $jml_mapel; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-book fa-2x text-gray-300" style="color: #dddfeb;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
                <h6 class="m-0 fw-bold text-primary">Statistik Kehadiran (Minggu Ini)</h6>
            </div>
            <div class="card-body">
                <div class="chart-area">
                    <canvas id="myAreaChart" style="height: 300px; width: 100%;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
                <h6 class="m-0 fw-bold text-primary">Informasi Pengguna</h6>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <img class="img-fluid px-3 px-sm-4 mt-3 mb-4" style="width: 10rem;" 
                         src="https://ui-avatars.com/api/?name=<?= $_SESSION['nama'] ?? 'User'; ?>&size=128&background=random" alt="...">
                </div>
                <p>Login sebagai: <b><?= $_SESSION['nama'] ?? 'Guest'; ?></b></p>
                <p>Role Akses: <span class="badge bg-secondary"><?= $_SESSION['role'] ?? 'Unknown'; ?></span></p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Data Dummy untuk Grafik
    const ctx = document.getElementById('myAreaChart').getContext('2d');
    const myChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'],
            datasets: [{
                label: 'Tingkat Kehadiran (%)',
                data: [95, 98, 92, 96, 89, 90],
                backgroundColor: 'rgba(78, 115, 223, 0.05)',
                borderColor: 'rgba(78, 115, 223, 1)',
                borderWidth: 2,
                pointRadius: 3,
                pointBackgroundColor: "rgba(78, 115, 223, 1)",
                tension: 0.3
            }]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, max: 100 }
            }
        }
    });
</script>