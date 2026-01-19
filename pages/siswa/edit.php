<?php
include '../../config/koneksi.php';
session_start();

// 1. Cek Login
if (!isset($_SESSION['status'])) {
    header("Location: " . $base_url . "auth/login.php");
    exit;
}

// 2. Cek apakah ada ID di URL?
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// 3. Ambil Data Siswa Berdasarkan ID
$query_data = mysqli_query($koneksi, "SELECT * FROM siswa WHERE id='$id'");
$siswa = mysqli_fetch_assoc($query_data);

// Jika data tidak ditemukan
if (mysqli_num_rows($query_data) < 1) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// 4. PROSES UPDATE DATA
if (isset($_POST['update'])) {
    $nisn   = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jk     = $_POST['jk'];
    $kelas  = $_POST['kelas_id'];
    $status = $_POST['status'];
    
    // Cek apakah user pilih foto baru?
    $foto_nama = $_FILES['foto']['name'];
    
    if($foto_nama != "") {
        // --- PROSES UPLOAD FOTO BARU ---
        $ekstensi_diperbolehkan = array('png','jpg','jpeg');
        $x = explode('.', $foto_nama);
        $ekstensi = strtolower(end($x));
        $nama_file_baru = time() . '-' . $foto_nama; // Nama unik biar tidak bentrok
        $path_folder = "../../assets/img/siswa/" . $nama_file_baru;
        $tmp_file = $_FILES['foto']['tmp_name'];

        // Cek Ekstensi
        if(in_array($ekstensi, $ekstensi_diperbolehkan) === true){
            // Upload File
            if(move_uploaded_file($tmp_file, $path_folder)){
                
                // Hapus foto lama jika ada & bukan file default (opsional)
                if($siswa['foto'] != "" && file_exists("../../assets/img/siswa/" . $siswa['foto'])){
                    unlink("../../assets/img/siswa/" . $siswa['foto']);
                }

                // Query Update DENGAN Foto
                $query_update = "UPDATE siswa SET 
                                 nisn='$nisn', 
                                 nama_lengkap='$nama', 
                                 jenis_kelamin='$jk', 
                                 kelas_id='$kelas', 
                                 status='$status', 
                                 foto='$nama_file_baru' 
                                 WHERE id='$id'";
            } else {
                echo "<script>alert('Gagal upload file!');</script>";
            }
        } else {
            echo "<script>alert('Format foto harus PNG, JPG, atau JPEG!'); window.location='edit.php?id=$id';</script>";
            exit;
        }
    } else {
        // --- Query Update TANPA Ganti Foto ---
        $query_update = "UPDATE siswa SET 
                         nisn='$nisn', 
                         nama_lengkap='$nama', 
                         jenis_kelamin='$jk', 
                         kelas_id='$kelas', 
                         status='$status' 
                         WHERE id='$id'";
    }
    
    // Eksekusi Query
    if (isset($query_update)) {
        if (mysqli_query($koneksi, $query_update)) {
            echo "<script>alert('Data Berhasil Diupdate!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal Update: " . mysqli_error($koneksi) . "');</script>";
        }
    }
}

include '../../layout/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title text-primary"><i class="fas fa-user-edit me-2"></i>Edit Data Siswa</h3>
    <a href="index.php" class="btn btn-secondary rounded-pill px-4 shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card shadow col-md-8 mx-auto">
    <div class="card-body p-4">
        <form action="" method="POST" enctype="multipart/form-data">
            
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label fw-bold">NISN</label>
                        <input type="text" name="nisn" class="form-control" value="<?= $siswa['nisn']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?= $siswa['nama_lengkap']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Jenis Kelamin</label>
                        <select name="jk" class="form-select" required>
                            <option value="L" <?= ($siswa['jenis_kelamin'] == 'L') ? 'selected' : ''; ?>>Laki-laki</option>
                            <option value="P" <?= ($siswa['jenis_kelamin'] == 'P') ? 'selected' : ''; ?>>Perempuan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Kelas</label>
                        <select name="kelas_id" class="form-select" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php
                            $q_kelas = mysqli_query($koneksi, "SELECT * FROM kelas WHERE status='aktif' ORDER BY tingkat, nama_kelas ASC");
                            while($k = mysqli_fetch_assoc($q_kelas)) {
                                $selected = ($k['id'] == $siswa['kelas_id']) ? 'selected' : '';
                                echo "<option value='".$k['id']."' $selected>".$k['tingkat']." - ".$k['nama_kelas']."</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-4 text-center">
                    <label class="form-label fw-bold d-block mb-3">Foto Siswa</label>
                    
                    <div class="mb-3">
                        <?php if($siswa['foto'] != ""): ?>
                            <img src="../../assets/img/siswa/<?= $siswa['foto']; ?>" class="img-thumbnail rounded-circle shadow-sm" style="width: 150px; height: 150px; object-fit: cover;">
                        <?php else: ?>
                            <img src="https://ui-avatars.com/api/?name=<?= $siswa['nama_lengkap']; ?>&size=150" class="img-thumbnail rounded-circle shadow-sm">
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <input type="file" name="foto" class="form-control form-control-sm">
                        <small class="text-muted d-block mt-1">Kosongkan jika tidak ingin mengubah foto</small>
                    </div>
                </div>
            </div>

            <hr>

            <div class="mb-4">
                <label class="form-label fw-bold">Status Siswa</label>
                <select name="status" class="form-select">
                    <option value="aktif" <?= ($siswa['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                    <option value="alumni" <?= ($siswa['status'] == 'alumni') ? 'selected' : ''; ?>>Alumni</option>
                    <option value="pindah" <?= ($siswa['status'] == 'pindah') ? 'selected' : ''; ?>>Pindah</option>
                    <option value="dropout" <?= ($siswa['status'] == 'dropout') ? 'selected' : ''; ?>>Drop Out</option>
                </select>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" name="update" class="btn btn-warning text-white py-2 fw-bold shadow-sm">
                    <i class="fas fa-save me-2"></i> UPDATE DATA
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>