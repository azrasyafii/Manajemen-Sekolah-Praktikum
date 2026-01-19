<?php
include '../../config/koneksi.php';
session_start();

if (isset($_POST['simpan'])) {
    $kode   = mysqli_real_escape_string($koneksi, $_POST['kode']);
    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
    // Jika guru tidak dipilih, set nilai NULL
    $guru   = !empty($_POST['guru_id']) ? "'".$_POST['guru_id']."'" : "NULL"; 
    $status = $_POST['status'];

    // Validasi Kode Unik
    $cek = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran WHERE kode_mapel='$kode'");
    if(mysqli_num_rows($cek) > 0){
        echo "<script>alert('Gagal! Kode Mapel sudah digunakan.');</script>";
    } else {
        $query = "INSERT INTO mata_pelajaran (kode_mapel, nama_mapel, guru_id, status) 
                  VALUES ('$kode', '$nama', $guru, '$status')";
        
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Mata Pelajaran Berhasil Disimpan!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
        }
    }
}

include '../../layout/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title text-primary">Tambah Mapel Baru</h3>
    <a href="index.php" class="btn btn-secondary rounded-pill px-4">Kembali</a>
</div>

<div class="card shadow col-md-8 mx-auto">
    <div class="card-body p-4">
        <form action="" method="POST">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Kode Mapel</label>
                    <input type="text" name="kode" class="form-control" placeholder="MTK-01" required>
                </div>
                
                <div class="col-md-8 mb-3">
                    <label class="form-label fw-bold">Nama Pelajaran</label>
                    <input type="text" name="nama" class="form-control" placeholder="Cth: Matematika Wajib" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Guru Pengampu</label>
                <select name="guru_id" class="form-select">
                    <option value="">-- Pilih Guru --</option>
                    <?php
                    // Ambil list guru aktif
                    $q_guru = mysqli_query($koneksi, "SELECT * FROM users WHERE role='guru' AND status='aktif' ORDER BY nama_lengkap ASC");
                    while($g = mysqli_fetch_assoc($q_guru)){
                        echo "<option value='".$g['id']."'>".$g['nama_lengkap']."</option>";
                    }
                    ?>
                </select>
                <small class="text-muted">*Bisa dikosongkan jika guru belum ditentukan</small>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Status</label>
                <select name="status" class="form-select">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Non-Aktif</option>
                </select>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" name="simpan" class="btn btn-primary py-2 fw-bold">
                    <i class="fas fa-save me-2"></i> SIMPAN MAPEL
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>