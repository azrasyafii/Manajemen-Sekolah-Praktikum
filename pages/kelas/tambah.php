<?php
include '../../config/koneksi.php';
session_start();

// PROSES SIMPAN DATA
if (isset($_POST['simpan'])) {
    $kode  = mysqli_real_escape_string($koneksi, $_POST['kode']);
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kapasitas = $_POST['kapasitas'];
    $tingkat = $_POST['tingkat'];
    $wali  = !empty($_POST['wali_id']) ? $_POST['wali_id'] : "NULL"; // Handle jika kosong
    $status = $_POST['status'];

    // Validasi Kode Kelas Unik
    $cek = mysqli_query($koneksi, "SELECT * FROM kelas WHERE kode_kelas='$kode'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Error: Kode Kelas sudah digunakan!');</script>";
    } else {
        $query = "INSERT INTO kelas (kode_kelas, nama_kelas, tingkat, kapasitas, wali_kelas_id, status) 
                  VALUES ('$kode', '$nama', '$tingkat', '$kapasitas', $wali, '$status')";
        
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Berhasil menyimpan data!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal: " . mysqli_error($koneksi) . "');</script>";
        }
    }
}

include '../../layout/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title text-primary">Tambah Kelas Baru</h3>
    <a href="index.php" class="btn btn-secondary rounded-pill px-4">Kembali</a>
</div>

<div class="card shadow col-md-8 mx-auto">
    <div class="card-body p-4">
        <form action="" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Kode Kelas (Unik)</label>
                    <input type="text" name="kode" class="form-control" placeholder="Cth: X-RPL-1" required>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Tingkat</label>
                    <select name="tingkat" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="X">X (Sepuluh)</option>
                        <option value="XI">XI (Sebelas)</option>
                        <option value="XII">XII (Dua Belas)</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Kelas Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Cth: Rekayasa Perangkat Lunak 1" required>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold">Kapasitas</label>
                <input type="number" name="kapasitas" class="form-control" value="30" required>
            </div>


            <div class="mb-3">
                <label class="form-label fw-bold">Wali Kelas</label>
                <select name="wali_id" class="form-select">
                    <option value="">-- Pilih Guru --</option>
                    <?php
                    // Ambil user yang role='guru' dan status='aktif'
                    $guru = mysqli_query($koneksi, "SELECT * FROM users WHERE role='guru' AND status='aktif'");
                    while($g = mysqli_fetch_assoc($guru)){
                        echo "<option value='".$g['id']."'>".$g['nama_lengkap']."</option>";
                    }
                    ?>
                </select>
                <small class="text-muted">*Boleh dikosongkan jika belum ada wali kelas</small>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Status Kelas</label>
                <select name="status" class="form-select">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Non-Aktif</option>
                </select>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" name="simpan" class="btn btn-primary py-2 fw-bold">
                    <i class="fas fa-save me-2"></i> SIMPAN DATA KELAS
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>