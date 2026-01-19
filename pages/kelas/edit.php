<?php
include '../../config/koneksi.php';
session_start();

// 1. Cek Login & ID
if (!isset($_SESSION['status'])) {
    header("Location: " . $base_url . "auth/login.php");
    exit;
}
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// 2. Ambil Data Kelas Lama
$query_data = mysqli_query($koneksi, "SELECT * FROM kelas WHERE id='$id'");
$kelas = mysqli_fetch_assoc($query_data);

if (mysqli_num_rows($query_data) < 1) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// 3. PROSES UPDATE
if (isset($_POST['update'])) {
    $kode      = mysqli_real_escape_string($koneksi, $_POST['kode']);
    $nama      = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $tingkat   = $_POST['tingkat'];
    $kapasitas = $_POST['kapasitas'];
    $status    = $_POST['status'];
    
    // Handle Wali Kelas (Jika kosong set NULL)
    $wali = !empty($_POST['wali_id']) ? "'".$_POST['wali_id']."'" : "NULL";

    // Update Query
    $query_update = "UPDATE kelas SET 
                     kode_kelas = '$kode',
                     nama_kelas = '$nama',
                     tingkat = '$tingkat',
                     kapasitas = '$kapasitas',
                     wali_kelas_id = $wali,
                     status = '$status'
                     WHERE id = '$id'";
    
    if (mysqli_query($koneksi, $query_update)) {
        echo "<script>alert('Data Kelas Berhasil Diperbaharui!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal Update: " . mysqli_error($koneksi) . "');</script>";
    }
}

include '../../layout/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title text-primary"><i class="fas fa-edit me-2"></i>Edit Data Kelas</h3>
    <a href="index.php" class="btn btn-secondary rounded-pill px-4 shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card shadow col-md-8 mx-auto">
    <div class="card-body p-4">
        <form action="" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Kode Kelas</label>
                    <input type="text" name="kode" class="form-control" value="<?= $kelas['kode_kelas']; ?>" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Tingkat</label>
                    <select name="tingkat" class="form-select" required>
                        <option value="X" <?= ($kelas['tingkat'] == 'X') ? 'selected' : ''; ?>>X (Sepuluh)</option>
                        <option value="XI" <?= ($kelas['tingkat'] == 'XI') ? 'selected' : ''; ?>>XI (Sebelas)</option>
                        <option value="XII" <?= ($kelas['tingkat'] == 'XII') ? 'selected' : ''; ?>>XII (Dua Belas)</option>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-8">
                    <label class="form-label fw-bold">Nama Kelas Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= $kelas['nama_kelas']; ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Kapasitas</label>
                    <input type="number" name="kapasitas" class="form-control" value="<?= $kelas['kapasitas']; ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Wali Kelas</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="fas fa-user-tie"></i></span>
                    <select name="wali_id" class="form-select">
                        <option value="">-- Tidak Ada Wali Kelas --</option>
                        <?php
                        // Ambil user role guru
                        $guru = mysqli_query($koneksi, "SELECT * FROM users WHERE role='guru' AND status='aktif' ORDER BY nama_lengkap ASC");
                        
                        while($g = mysqli_fetch_assoc($guru)){
                            // Logic Selected: Jika ID guru sama dengan wali_kelas_id di data kelas
                            $selected = ($g['id'] == $kelas['wali_kelas_id']) ? 'selected' : '';
                            
                            echo "<option value='".$g['id']."' $selected>".$g['nama_lengkap']."</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Status Kelas</label>
                <select name="status" class="form-select">
                    <option value="aktif" <?= ($kelas['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                    <option value="nonaktif" <?= ($kelas['status'] == 'nonaktif') ? 'selected' : ''; ?>>Non-Aktif</option>
                </select>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" name="update" class="btn btn-primary py-2 fw-bold shadow-sm">
                    <i class="fas fa-save me-2"></i> UPDATE DATA KELAS
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>