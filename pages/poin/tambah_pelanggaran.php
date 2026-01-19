<?php
include '../../config/koneksi.php';
session_start();

// 1. Cek Login
if (!isset($_SESSION['status'])) {
    header("Location: ../../auth/login.php");
    exit;
}

// 2. PROSES SIMPAN DATA
if (isset($_POST['simpan_poin'])) {
    $siswa_id  = $_POST['siswa_id'];
    $jenis     = $_POST['jenis_pelanggaran'];
    $poin      = $_POST['poin'];
    $tanggal   = $_POST['tanggal'];
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    
    // Ambil ID User yang sedang login sebagai pelapor/penindak
    $ditindak_oleh = $_SESSION['id_user']; 

    // Query Insert
    $sql = "INSERT INTO poin_pelanggaran (siswa_id, jenis_pelanggaran, poin, tanggal, deskripsi, ditindak_oleh, status) 
            VALUES ('$siswa_id', '$jenis', '$poin', '$tanggal', '$deskripsi', '$ditindak_oleh', 'pending')";
            
    if (mysqli_query($koneksi, $sql)) {
        // Update Total Poin di Tabel Siswa (Increment)
        mysqli_query($koneksi, "UPDATE siswa SET total_poin_pelanggaran = total_poin_pelanggaran + $poin WHERE id='$siswa_id'");
        
        echo "<script>alert('Pelanggaran berhasil dicatat!');window.location='riwayat.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($koneksi) . "');</script>";
    }
}

include '../../layout/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Input Pelanggaran</h3>
    
    <a href="riwayat.php" class="btn btn-secondary rounded-pill px-4 shadow-sm">
        <i class="fas fa-arrow-left me-1"></i> Kembali ke Riwayat
    </a>
</div>

<div class="card shadow col-md-8 mx-auto">
    <div class="card-header py-3 bg-white">
        <h6 class="m-0 fw-bold text-danger">Form Catatan Kedisiplinan</h6>
    </div>
    <div class="card-body p-4">
        <form action="" method="POST">
            
            <div class="mb-3">
                <label class="form-label fw-bold">Nama Siswa</label>
                <select name="siswa_id" class="form-select select2" required>
                    <option value="">-- Cari Nama Siswa --</option>
                    <?php
                    // Ambil siswa aktif beserta kelasnya
                    $q_siswa = mysqli_query($koneksi, "SELECT s.id, s.nama_lengkap, k.nama_kelas 
                                                       FROM siswa s
                                                       JOIN kelas k ON s.kelas_id = k.id 
                                                       WHERE s.status='aktif' 
                                                       ORDER BY s.nama_lengkap ASC");
                    while($s = mysqli_fetch_assoc($q_siswa)) {
                        echo "<option value='{$s['id']}'>{$s['nama_lengkap']} - {$s['nama_kelas']}</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label fw-bold">Jenis Pelanggaran</label>
                    <select name="jenis_pelanggaran" class="form-select" id="jenis" required onchange="setPoin()">
                        <option value="" data-poin="0">-- Pilih Jenis --</option>
                        <option value="ringan" data-poin="5">Ringan (Atribut tidak lengkap, terlambat, dll)</option>
                        <option value="sedang" data-poin="15">Sedang (Bolos, merokok, berkelahi)</option>
                        <option value="berat" data-poin="50">Berat (Narkoba, Sajam, Tindak Kriminal)</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Poin Sanksi</label>
                    <input type="number" name="poin" id="inputPoin" class="form-control bg-light" value="0" readonly>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Tanggal Kejadian</label>
                <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Deskripsi / Kronologi</label>
                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan detail pelanggaran siswa..." required></textarea>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" name="simpan_poin" class="btn btn-danger py-2 fw-bold shadow-sm">
                    <i class="fas fa-save me-2"></i> SIMPAN DATA PELANGGARAN
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Aktifkan Select2 dengan Tema Bootstrap 5
        $('.select2').select2({
            theme: 'bootstrap-5'
        });
    });

    // Fungsi Mengisi Poin Otomatis
    function setPoin() {
        // Ambil data-poin dari option yang dipilih
        var poin = $('#jenis').find(':selected').data('poin');
        // Isi ke input poin
        $('#inputPoin').val(poin);
    }
</script>