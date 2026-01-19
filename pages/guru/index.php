<?php
include '../../config/koneksi.php';
session_start();

// Cek Login
if (!isset($_SESSION['status'])) {
    header("Location: " . $base_url . "auth/login.php");
    exit;
}

include '../../layout/header.php'; 

// Query: Hanya ambil user dengan role 'guru'
$query = "SELECT * FROM users WHERE role = 'guru' ORDER BY nama_lengkap ASC";
$result = mysqli_query($koneksi, $query);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title text-primary"><i class="fas fa-chalkboard-teacher me-2"></i>Data Guru</h3>
    <a href="tambah.php" class="btn btn-primary shadow-sm rounded-pill px-4">
        <i class="fas fa-plus me-1"></i> Tambah Guru
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>NIP</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Status</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['nip'] ?? '-'; ?></td>
                        <td class="fw-bold text-dark"><?= $row['nama_lengkap']; ?></td>
                        <td><?= $row['username']; ?></td>
                        <td>
                            <?php if($row['status'] == 'aktif'): ?>
                                <span class="badge bg-success rounded-pill px-3">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-danger rounded-pill px-3">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-info text-white rounded-circle shadow-sm" title="Edit Guru">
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