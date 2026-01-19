<?php
// 1. Error Reporting (Bantu debugging jika ada masalah)
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../../config/koneksi.php';
session_start();

// 2. Cek Login
if (!isset($_SESSION['status'])) {
    header("Location: ../../auth/login.php");
    exit;
}

// 3. Cek Parameter ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// 4. Ambil Data Guru Lama
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE id='$id' AND role='guru'");
$data  = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data Guru tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// 5. PROSES UPDATE DATA
if (isset($_POST['update'])) {
    $nip      = mysqli_real_escape_string($koneksi, $_POST['nip']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $status   = $_POST['status'];
    $password_baru = $_POST['password'];

    // Validasi Unik: Cek apakah Username/NIP dipakai orang lain? (Kecuali diri sendiri)
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE (username='$username' OR nip='$nip') AND id != '$id'");
    
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Gagal! Username atau NIP sudah digunakan user lain.');</script>";
    } else {
        
        // Logika Ganti Password
        if (!empty($password_baru)) {
            // Jika admin isi password baru, update password
            // (Ingat: di tutorial ini kita pakai plain text. Jika pakai hash, gunakan password_hash($password_baru, PASSWORD_DEFAULT))
            $query_update = "UPDATE users SET 
                             nip='$nip', 
                             nama_lengkap='$nama', 
                             username='$username', 
                             password='$password_baru', 
                             status='$status' 
                             WHERE id='$id'";
        } else {
            // Jika kosong, jangan ubah password
            $query_update = "UPDATE users SET 
                             nip='$nip', 
                             nama_lengkap='$nama', 
                             username='$username', 
                             status='$status' 
                             WHERE id='$id'";
        }

        if (mysqli_query($koneksi, $query_update)) {
            echo "<script>alert('Data Guru Berhasil Diperbaharui!'); window.location='index.php';</script>";
        } else {
            die("Error Update: " . mysqli_error($koneksi));
        }
    }
}

include '../../layout/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title text-primary"><i class="fas fa-user-edit me-2"></i>Edit Data Guru</h3>
    <a href="index.php" class="btn btn-secondary rounded-pill px-4 shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card shadow col-md-8 mx-auto">
    <div class="card-body p-4">
        <form action="" method="POST">
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">NIP</label>
                    <input type="number" name="nip" class="form-control" value="<?= $data['nip']; ?>" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= $data['nama_lengkap']; ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Username</label>
                    <input type="text" name="username" class="form-control" value="<?= $data['username']; ?>" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Password Baru</label>
                    <input type="text" name="password" class="form-control" placeholder="Kosongkan jika tidak diganti">
                    <small class="text-muted d-block mt-1">*Hanya isi jika ingin mereset password guru</small>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Status Akun</label>
                <select name="status" class="form-select">
                    <option value="aktif" <?= ($data['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                    <option value="nonaktif" <?= ($data['status'] == 'nonaktif') ? 'selected' : ''; ?>>Non-Aktif</option>
                </select>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" name="update" class="btn btn-warning text-white py-2 fw-bold shadow-sm">
                    <i class="fas fa-save me-2"></i> UPDATE DATA GURU
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>