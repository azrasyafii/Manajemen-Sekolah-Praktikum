<?php
// Tampilkan Error biar jelas
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../../config/koneksi.php';
session_start();

// 1. Cek Login (Jika gagal, stop script)
if (!isset($_SESSION['status'])) {
    echo "<script>window.location='../../auth/login.php';</script>";
    exit;
}

// 2. Logic Update Status
if (isset($_GET['aksi']) && $_GET['aksi'] == 'selesai') {
    $id = $_GET['id'];
    mysqli_query($koneksi, "UPDATE poin_pelanggaran SET status='selesai' WHERE id='$id'");
    echo "<script>window.location='riwayat.php';</script>";
}

include '../../layout/header.php'; 

// 3. Query Data (Versi Paling Aman)
// Menggunakan IFNULL agar jika data guru dihapus, tidak error
$query = "SELECT 
            pp.id AS id_pelanggaran, 
            pp.tanggal, 
            pp.jenis_pelanggaran, 
            pp.poin, 
            pp.deskripsi, 
            pp.status,
            s.nama_lengkap AS nama_siswa, 
            k.nama_kelas
          FROM poin_pelanggaran pp
          JOIN siswa s ON pp.siswa_id = s.id
          LEFT JOIN kelas k ON s.kelas_id = k.id
          ORDER BY pp.tanggal DESC";

$result = mysqli_query($koneksi, $query);

// Cek apakah tabel poin_pelanggaran sudah dibuat?
if (!$result) {
    die('<div class="alert alert-danger">
        <strong>Error Database!</strong><br>
        Tabel <code>poin_pelanggaran</code> belum ada.<br>
        Silakan jalankan kode SQL yang saya berikan di Langkah 1.
        <br><br>Pesan asli: '.mysqli_error($koneksi).'
    </div>');
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title text-danger">Riwayat Pelanggaran</h3>
    <a href="tambah_pelanggaran.php" class="btn btn-danger rounded-pill px-4">
        + Catat Pelanggaran
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="bg-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Pelanggaran</th>
                        <th>Poin</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= $row['tanggal']; ?></td>
                            <td>
                                <b><?= $row['nama_siswa']; ?></b><br>
                                <small class="text-muted"><?= $row['nama_kelas']; ?></small>
                            </td>
                            <td>
                                <span class="badge bg-warning text-dark"><?= strtoupper($row['jenis_pelanggaran']); ?></span>
                                <br><small><?= $row['deskripsi']; ?></small>
                            </td>
                            <td class="text-danger fw-bold text-center">+<?= $row['poin']; ?></td>
                            <td class="text-center">
                                <?php if($row['status'] == 'selesai'): ?>
                                    <span class="badge bg-success">Selesai</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="riwayat.php?aksi=selesai&id=<?= $row['id_pelanggaran']; ?>" class="btn btn-sm btn-success">✓</a>
                                <a href="hapus.php?id=<?= $row['id_pelanggaran']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">X</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-3">Belum ada data pelanggaran.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>