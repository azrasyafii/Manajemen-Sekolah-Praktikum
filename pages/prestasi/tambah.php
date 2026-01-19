<?php
// --- 1. FITUR DEBUGGING (Supaya ketahuan erornya dimana) ---
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../../config/koneksi.php';
session_start();

// Cek Login
if (!isset($_SESSION['status'])) {
    header("Location: ../../auth/login.php");
    exit;
}

// --- PROSES SIMPAN DATA ---
if (isset($_POST['simpan'])) {
    
    // Ambil Data dari Form
    $siswa_id = $_POST['siswa_id'];
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama_prestasi']);
    $jenis    = $_POST['jenis'];
    $tingkat  = $_POST['tingkat'];
    $peringkat= $_POST['peringkat'];
    $poin     = $_POST['poin'];
    $tanggal  = $_POST['tanggal'];
    $ket      = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    
    // Ambil ID Admin yang login
    $created_by = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 'NULL';

    // Validasi Sederhana
    if(empty($siswa_id) || empty($nama) || empty($poin)){
        echo "<script>alert('Harap lengkapi Nama Siswa, Nama Prestasi, dan Poin!');</script>";
    } else {
        
        // A. QUERY INSERT PRESTASI
        $query_insert = "INSERT INTO poin_prestasi 
                        (siswa_id, jenis_prestasi, nama_prestasi, tingkat, peringkat, poin, tanggal, keterangan, created_by)
                        VALUES 
                        ('$siswa_id', '$jenis', '$nama', '$tingkat', '$peringkat', '$poin', '$tanggal', '$ket', $created_by)";

        // Eksekusi Insert
        if (mysqli_query($koneksi, $query_insert)) {
            
            // B. QUERY UPDATE TOTAL POIN SISWA
            $query_update = "UPDATE siswa SET total_poin_prestasi = total_poin_prestasi + $poin WHERE id='$siswa_id'";
            
            if(mysqli_query($koneksi, $query_update)) {
                echo "<script>alert('Berhasil! Data tersimpan dan Poin Siswa bertambah.'); window.location='riwayat.php';</script>";
            } else {
                // Eror saat update siswa
                echo "<div class='alert alert-danger'>Gagal Update Poin Siswa: " . mysqli_error($koneksi) . "</div>";
            }

        } else {
            // Eror saat insert prestasi
            echo "<div class='alert alert-danger'>
                    <h4>Gagal Menyimpan Data!</h4>
                    <p>Pesan Error SQL: " . mysqli_error($koneksi) . "</p>
                    <p>Pastikan Anda sudah menjalankan SQL Create Table di phpMyAdmin.</p>
                  </div>";
        }
    }
}

include '../../layout/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title text-success"><i class="fas fa-trophy me-2"></i>Catat Prestasi</h3>
    <a href="riwayat.php" class="btn btn-secondary rounded-pill px-4">Kembali</a>
</div>

<div class="card shadow col-md-10 mx-auto">
    <div class="card-body p-4">
        <form action="" method="POST">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Siswa</label>
                        <select name="siswa_id" class="form-select select2" required>
                            <option value="">-- Pilih Siswa --</option>
                            <?php
                            // Ambil data siswa aktif
                            $q = mysqli_query($koneksi, "SELECT s.id, s.nama_lengkap, k.nama_kelas 
                                                         FROM siswa s 
                                                         JOIN kelas k ON s.kelas_id = k.id 
                                                         WHERE s.status='aktif' 
                                                         ORDER BY s.nama_lengkap ASC");
                            while($s = mysqli_fetch_assoc($q)){
                                echo "<option value='{$s['id']}'>{$s['nama_lengkap']} - {$s['nama_kelas']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Kegiatan/Prestasi</label>
                        <input type="text" name="nama_prestasi" class="form-control" placeholder="Contoh: Juara 1 Lomba Coding" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Jenis</label>
                            <select name="jenis" class="form-select">
                                <option value="akademik">Akademik</option>
                                <option value="non-akademik">Non-Akademik</option>
                                <option value="olahraga">Olahraga</option>
                                <option value="seni">Seni</option>
                                <option value="sosial">Sosial</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tingkat</label>
                        <select name="tingkat" class="form-select" required>
                            <option value="sekolah">Sekolah</option>
                            <option value="kecamatan">Kecamatan</option>
                            <option value="kabupaten">Kabupaten/Kota</option>
                            <option value="provinsi">Provinsi</option>
                            <option value="nasional">Nasional</option>
                            <option value="internasional">Internasional</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-bold">Peringkat</label>
                            <select name="peringkat" class="form-select" id="peringkat" onchange="autoPoin()">
                                <option value="partisipasi" data-poin="5">Partisipasi</option>
                                <option value="harapan" data-poin="10">Harapan</option>
                                <option value="juara_3" data-poin="15">Juara 3</option>
                                <option value="juara_2" data-poin="20">Juara 2</option>
                                <option value="juara_1" data-poin="30">Juara 1</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Poin</label>
                            <input type="number" name="poin" id="inputPoin" class="form-control bg-light" value="5" readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan tambahan..."></textarea>
                    </div>
                </div>
            </div>

            <button type="submit" name="simpan" class="btn btn-success w-100 fw-bold py-2 shadow-sm">
                <i class="fas fa-save me-2"></i> SIMPAN PRESTASI
            </button>
        </form>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Aktifkan Select2
        $('.select2').select2({
            theme: 'bootstrap-5'
        });
    });

    // Auto update poin saat peringkat dipilih
    function autoPoin() {
        var poin = $('#peringkat').find(':selected').data('poin');
        $('#inputPoin').val(poin);
    }
</script>