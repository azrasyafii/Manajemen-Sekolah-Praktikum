<?php
// --- DEBUGGING MODE ON ---
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../../config/koneksi.php';
session_start();

// 1. Cek Login
if (!isset($_SESSION['status'])) {
    header("Location: ../../auth/login.php");
    exit;
}

// 2. Ambil ID dari URL
$id = isset($_GET['id']) ? $_GET['id'] : '';

// Jika ID Kosong, matikan script dan kasih pesan
if ($id == '') {
    die('<div class="alert alert-danger m-4">Error: ID Mata Pelajaran tidak ditemukan di URL. <br> Silakan kembali ke halaman Data Mapel dan klik tombol Edit ulang.</div>');
}

// 3. Ambil Data dari Database
$query = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran WHERE id='$id'");
$data  = mysqli_fetch_assoc($query);

// Jika Data Tidak Ada di DB
if (!$data) {
    die('<div class="alert alert-danger m-4">Error: Data dengan ID '.$id.' tidak ditemukan di database.</div>');
}

// 4. PROSES UPDATE (Simpan Data)
if (isset($_POST['update'])) {
    $kode    = $_POST['kode'];
    $nama    = $_POST['nama'];
    $tingkat = $_POST['tingkat'];
    $status  = $_POST['status'];
    
    // Logic Guru: Jika kosong ubah jadi NULL, jika ada isinya pakai tanda kutip
    $guru_id = "NULL";
    if (!empty($_POST['guru_id'])) {
        $guru_id = "'" . $_POST['guru_id'] . "'";
    }

    // Query Update
    $q_update = "UPDATE mata_pelajaran SET 
                 kode_mapel = '$kode',
                 nama_mapel = '$nama',
                 tingkat = '$tingkat',
                 guru_id = $guru_id,
                 status = '$status'
                 WHERE id = '$id'";

    if (mysqli_query($koneksi, $q_update)) {
        echo "<script>alert('Berhasil Update Data!'); window.location='index.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Gagal Update: " . mysqli_error($koneksi) . "</div>";
    }
}

include '../../layout/header.php'; 
?>

<div class="container-fluid mt-4"> <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="page-title text-primary">Edit Mata Pelajaran</h3>
        <a href="index.php" class="btn btn-secondary rounded-pill px-4">Kembali</a>
    </div>

    <div class="card shadow col-md-8 mx-auto">
        <div class="card-body p-4">
            <form action="" method="POST">
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Kode Mapel</label>
                        <input type="text" name="kode" class="form-control" value="<?= $data['kode_mapel'] ?? ''; ?>" required>
                    </div>

                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-bold">Tingkat</label>
                        <select name="tingkat" class="form-select" required>
                            <?php $t = $data['tingkat'] ?? ''; ?>
                            <option value="semua" <?= ($t == 'semua') ? 'selected' : ''; ?>>Semua Tingkat</option>
                            <option value="X" <?= ($t == 'X') ? 'selected' : ''; ?>>Kelas X</option>
                            <option value="XI" <?= ($t == 'XI') ? 'selected' : ''; ?>>Kelas XI</option>
                            <option value="XII" <?= ($t == 'XII') ? 'selected' : ''; ?>>Kelas XII</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Mata Pelajaran</label>
                    <input type="text" name="nama" class="form-control" value="<?= $data['nama_mapel'] ?? ''; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Guru Pengampu</label>
                    <select name="guru_id" class="form-select">
                        <option value="">-- Pilih Guru --</option>
                        <?php
                        $q_guru = mysqli_query($koneksi, "SELECT * FROM users WHERE role='guru' AND status='aktif'");
                        while($g = mysqli_fetch_assoc($q_guru)) {
                            // Cek apakah guru_id di mapel sama dengan id guru di loop
                            $current_guru = $data['guru_id'] ?? '';
                            $selected = ($g['id'] == $current_guru) ? 'selected' : '';
                            
                            echo "<option value='".$g['id']."' $selected>".$g['nama_lengkap']."</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Status</label>
                    <select name="status" class="form-select">
                        <?php $s = $data['status'] ?? 'aktif'; ?>
                        <option value="aktif" <?= ($s == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                        <option value="nonaktif" <?= ($s == 'nonaktif') ? 'selected' : ''; ?>>Non-Aktif</option>
                    </select>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" name="update" class="btn btn-warning text-white py-2 fw-bold">
                        SIMPAN PERUBAHAN
                    </button>
                </div>
            </form>
        </div>
    </div>

</div> <?php include '../../layout/footer.php'; ?>