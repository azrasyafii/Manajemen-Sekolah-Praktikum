<?php
include '../../config/koneksi.php';
session_start();
if (!isset($_SESSION['status'])) { header("Location: ../../auth/login.php"); exit; }
include '../../layout/header.php'; 

// Query JOIN 3 Tabel
$query = "SELECT p.*, s.nama_lengkap, k.nama_kelas 
          FROM poin_prestasi p
          JOIN siswa s ON p.siswa_id = s.id
          LEFT JOIN kelas k ON s.kelas_id = k.id
          ORDER BY p.tanggal DESC";
$result = mysqli_query($koneksi, $query);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title text-success"><i class="fas fa-medal me-2"></i>Riwayat Prestasi</h3>
    <a href="tambah.php" class="btn btn-success rounded-pill px-4 shadow-sm"><i class="fas fa-plus"></i> Tambah</a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable">
                <thead class="bg-success text-white">
                    <tr>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Prestasi</th>
                        <th>Tingkat/Juara</th>
                        <th>Poin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                        <td>
                            <strong><?= $row['nama_lengkap']; ?></strong><br>
                            <span class="badge bg-secondary"><?= $row['nama_kelas']; ?></span>
                        </td>
                        <td><?= $row['judul_prestasi']; ?></td>
                        <td>
                            <span class="badge bg-info text-dark"><?= ucfirst($row['tingkat']); ?></span>
                            <span class="badge bg-warning text-dark"><?= ucfirst(str_replace('_', ' ', $row['peringkat'])); ?></span>
                        </td>
                        <td class="text-center fw-bold text-success">+<?= $row['poin']; ?></td>
                        <td class="text-center">
                            <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger rounded-circle" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>