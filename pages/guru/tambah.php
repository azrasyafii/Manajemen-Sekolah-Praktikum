<?php
include '../../config/koneksi.php';
session_start();

if (isset($_POST['simpan'])) {
    // Ambil & Bersihkan Input
    $nip      = mysqli_real_escape_string($koneksi, $_POST['nip']);
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password']; // Password plain text (sesuai login sebelumnya)
    $status   = $_POST['status'];
    
    // 1. Cek apakah Username atau NIP sudah ada?
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username' OR nip='$nip'");
    
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Gagal! Username atau NIP sudah terdaftar.');</script>";
    } else {
        // 2. Insert Data (Role otomatis di-set 'guru')
        $query = "INSERT INTO users (nip, nama_lengkap, username, password, role, status) 
                  VALUES ('$nip', '$nama', '$username', '$password', 'guru', '$status')";
        
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Data Guru Berhasil Disimpan!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Error Database: " . mysqli_error($koneksi) . "');</script>";
        }
    }
}

include '../../layout/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title text-primary">Tambah Guru Baru</h3>
    <a href="index.php" class="btn btn-secondary rounded-pill px-4">Kembali</a>
</div>

<div class="card shadow col-md-8 mx-auto">
    <div class="card-body p-4">
        <form action="" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">NIP (Nomor Induk Pegawai)</label>
                    <input type="number" name="nip" class="form-control" placeholder="198xxxxxxx" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nama Lengkap & Gelar</label>
                    <input type="text" name="nama" class="form-control" placeholder="Cth: Budi Santoso, S.Kom" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Username Login</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Password</label>
                    <input type="text" name="password" class="form-control" value="guru123" required>
                    <small class="text-muted">*Default password bisa diubah</small>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Status Akun</label>
                <select name="status" class="form-select">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Non-Aktif (Cuti/Keluar)</option>
                </select>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" name="simpan" class="btn btn-primary py-2 fw-bold">
                    <i class="fas fa-save me-2"></i> SIMPAN DATA GURU
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>