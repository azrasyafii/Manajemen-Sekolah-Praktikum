<?php
// 1. Include Config (Wajib paling atas)
// Sesuaikan jumlah '../' dengan kedalaman folder
include '../../config/koneksi.php';

// 2. Cek Login (Bisa dibuat file terpisah cek_login.php nanti)
session_start();
if (!isset($_SESSION['status'])) {
    header("Location: " . $base_url . "auth/login.php");
    exit;
}

// 3. Include Header
include '../../layout/header.php'; 

// 4. Query Data
$query = "SELECT siswa.*, kelas.nama_kelas FROM siswa LEFT JOIN kelas ON siswa.kelas_id = kelas.id ORDER BY siswa.id DESC";
$result = mysqli_query($koneksi, $query);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title text-primary"><i class="fas fa-user-graduate me-2"></i>Data Siswa</h3>
    <a href="tambah.php" class="btn btn-primary shadow-sm rounded-pill px-4">
        <i class="fas fa-plus me-1"></i> Tambah Baru
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>NISN</th>
                        <th>Nama Lengkap</th>
                        <th>L/P</th>
                        <th>Kelas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td class="align-middle"><?= $row['nisn']; ?></td>
                        <td class="align-middle fw-bold text-dark"><?= $row['nama_lengkap']; ?></td>
                        <td class="align-middle text-center">
                            <?php if($row['jenis_kelamin']=='L'): ?>
                                <span class="badge rounded-pill bg-primary">L</span>
                            <?php else: ?>
                                <span class="badge rounded-pill bg-danger">P</span>
                            <?php endif; ?>
                        </td>
                        <td class="align-middle"><?= $row['nama_kelas']; ?></td>
                        <td class="align-middle">
                            <span class="badge bg-light text-success border border-success px-3">Aktif</span>
                        </td>
                        <td class="align-middle text-center">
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

<script>
    $('.btn-hapus').on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href');
        
        Swal.fire({
            title: 'Yakin hapus data?',
            text: "Data tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.location.href = href;
            }
        })
    });
</script>