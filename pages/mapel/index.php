<?php
include '../../config/koneksi.php';
session_start();

// Cek Login
if (!isset($_SESSION['status'])) {
    header("Location: " . $base_url . "auth/login.php");
    exit;
}

include '../../layout/header.php'; 

// Query: Ambil Mapel + Nama Guru
$query = "SELECT mata_pelajaran.*, users.nama_lengkap AS nama_guru 
          FROM mata_pelajaran 
          LEFT JOIN users ON mata_pelajaran.guru_id = users.id 
          ORDER BY mata_pelajaran.nama_mapel ASC";
$result = mysqli_query($koneksi, $query);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title text-primary"><i class="fas fa-book me-2"></i>Mata Pelajaran</h3>
    <a href="tambah.php" class="btn btn-primary shadow-sm rounded-pill px-4">
        <i class="fas fa-plus me-1"></i> Tambah Mapel
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Kode</th>
                        <th>Nama Mata Pelajaran</th>
                        <th>Guru Pengampu</th>
                        <th>Status</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><span class="badge bg-secondary"><?= $row['kode_mapel']; ?></span></td>
                        <td class="fw-bold text-dark"><?= $row['nama_mapel']; ?></td>
                        <td>
                            <?php if($row['nama_guru']): ?>
                                <i class="fas fa-user-tie text-muted me-1"></i> <?= $row['nama_guru']; ?>
                            <?php else: ?>
                                <span class="text-muted small fst-italic">- Belum ditentukan -</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($row['status'] == 'aktif'): ?>
                                <span class="badge bg-success rounded-pill px-3">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-danger rounded-pill px-3">Nonaktif</span>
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