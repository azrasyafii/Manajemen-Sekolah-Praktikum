<?php
include '../../config/koneksi.php';
session_start();

// Cek Login
if (!isset($_SESSION['status'])) {
    header("Location: " . $base_url . "auth/login.php");
    exit;
}

include '../../layout/header.php'; 

// Query Data Kelas + Join Nama Wali Kelas
$query = "SELECT kelas.*, users.nama_lengkap AS nama_wali 
          FROM kelas 
          LEFT JOIN users ON kelas.wali_kelas_id = users.id 
          ORDER BY kelas.tingkat ASC, kelas.nama_kelas ASC";
$result = mysqli_query($koneksi, $query);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title text-primary"><i class="fas fa-chalkboard me-2"></i>Data Kelas</h3>
    <a href="tambah.php" class="btn btn-primary shadow-sm rounded-pill px-4">
        <i class="fas fa-plus me-1"></i> Tambah Kelas
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Kelas</th>
                    <th>Kelas & Tingkat</th>
                    <th>Wali Kelas</th>
                    <th>Kapasitas</th> <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><span class="badge bg-primary"><?= $row['kode_kelas']; ?></span></td>
                    <td>
                        <div class="fw-bold"><?= $row['nama_kelas']; ?></div>
                        <small class="text-muted">Tingkat <?= $row['tingkat']; ?></small>
                    </td>
                    <td>
                        <?php if($row['nama_wali']): ?>
                            <i class="fas fa-user-tie text-secondary me-1"></i> <?= $row['nama_wali']; ?>
                        <?php else: ?>
                            <span class="text-muted fst-italic">- Kosong -</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-info text-dark"><?= $row['kapasitas']; ?> Siswa</span>
                    </td>
                    <td>
                        <?php if($row['status'] == 'aktif'): ?>
                            <span class="badge bg-success">Aktif</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Nonaktif</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-info text-white rounded-circle shadow-sm" title="Edit">
                            <i class="fas fa-pen"></i>
                        </a>
                        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger rounded-circle shadow-sm btn-hapus" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>