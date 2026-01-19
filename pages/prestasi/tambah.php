<?php
include '../../config/koneksi.php';
session_start();

// 1. Cek Login
if (!isset($_SESSION['status'])) {
    header("Location: ../../auth/login.php");
    exit;
}

// 2. PROSES SIMPAN PRESTASI
if (isset($_POST['simpan'])) {
    $siswa_id = $_POST['siswa_id'];
    $jenis    = $_POST['jenis'];
    $nama_pres= mysqli_real_escape_string($koneksi, $_POST['nama_prestasi']);
    $tingkat  = $_POST['tingkat'];
    $peringkat= $_POST['peringkat'];
    $poin     = $_POST['poin'];
    $tanggal  = $_POST['tanggal'];
    $ket      = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $pencatat = $_SESSION['id_user'];

    // Upload Bukti (Opsional)
    $nama_file = "";
    if(!empty($_FILES['bukti']['name'])){
        $foto_nama = $_FILES['bukti']['name'];
        $x = explode('.', $foto_nama);
        $ekstensi = strtolower(end($x));
        $nama_file = time()."-bukti.".$ekstensi;
        $path = "../../assets/img/prestasi/";
        
        // Buat folder jika belum ada
        if (!file_exists($path)) { mkdir($path, 0777, true); }
        
        move_uploaded_file($_FILES['bukti']['tmp_name'], $path . $nama_file);
    }

    // Query Insert
    $sql = "INSERT INTO poin_prestasi (siswa_id, jenis_prestasi, nama_prestasi, tingkat, peringkat, poin, tanggal, keterangan, bukti_foto, created_by, status) 
            VALUES ('$siswa_id', '$jenis', '$nama_pres', '$tingkat', '$peringkat', '$poin', '$tanggal', '$ket', '$nama_file', '$pencatat', 'approved')";

    if (mysqli_query($koneksi, $sql)) {
        // Update Total Poin Prestasi di Tabel Siswa
        mysqli_query($koneksi, "UPDATE siswa SET total_poin_prestasi = total_poin_prestasi + $poin WHERE id='$siswa_id'");
        
        echo "<script>alert('Prestasi berhasil dicatat!'); window.location='riwayat.php';</script>";
    } else {
        echo "<script>alert('Error: ".mysqli_error($koneksi)."');</script>";
    }
}

include '../../layout/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title text-success"><i class="fas fa-trophy me-2"></i>Input Prestasi Siswa</h3>
    <a href="../../index.php" class="btn btn-secondary rounded-pill px-4">Kembali</a>
</div>

<div class="card shadow col-md-9 mx-auto">
    <div class="card-header py-3 bg-white border-bottom-success">
        <h6 class="m-0 fw-bold text-success">Form Pencatatan Prestasi</h6>
    </div>
    <div class="card-body p-4">
        <form action="" method="POST" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label class="form-label fw-bold">Nama Siswa Berprestasi</label>
                <select name="siswa_id" class="form-select select2" required>
                    <option value="">-- Cari Siswa --</option>
                    <?php
                    $q_siswa = mysqli_query($koneksi, "SELECT s.id, s.nama_lengkap, k.nama_kelas FROM siswa s JOIN kelas k ON s.kelas_id = k.id WHERE s.status='aktif' ORDER BY s.nama_lengkap ASC");
                    while($s = mysqli_fetch_assoc($q_siswa)){
                        echo "<option value='{$s['id']}'>{$s['nama_lengkap']} - {$s['nama_kelas']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Bidang / Jenis</label>
                    <select name="jenis" class="form-select" required>
                        <option value="akademik">Akademik (Olimpiade, Cerdas Cermat)</option>
                        <option value="non-akademik">Non-Akademik (Pramuka, Paskibra)</option>
                        <option value="olahraga">Olahraga (Futsal, Basket, Lari)</option>
                        <option value="seni">Seni (Menyanyi, Lukis, Tari)</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nama Kejuaraan/Lomba</label>
                    <input type="text" name="nama_prestasi" class="form-control" placeholder="Cth: Juara 1 Lomba Coding Nasional" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Tingkat</label>
                    <select name="tingkat" id="tingkat" class="form-select" onchange="hitungPoin()" required>
                        <option value="sekolah">Sekolah (Internal)</option>
                        <option value="kecamatan">Kecamatan</option>
                        <option value="kabupaten">Kabupaten/Kota</option>
                        <option value="provinsi">Provinsi</option>
                        <option value="nasional">Nasional</option>
                        <option value="internasional">Internasional</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold">Peringkat</label>
                    <select name="peringkat" id="peringkat" class="form-select" onchange="hitungPoin()" required>
                        <option value="juara_1">Juara 1</option>
                        <option value="juara_2">Juara 2</option>
                        <option value="juara_3">Juara 3</option>
                        <option value="harapan">Harapan / Favorit</option>
                        <option value="partisipasi">Peserta / Partisipasi</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-bold text-success">Poin (Otomatis)</label>
                    <input type="number" name="poin" id="inputPoin" class="form-control fw-bold text-success" value="0" readonly>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Bukti Foto/Sertifikat</label>
                    <input type="file" name="bukti" class="form-control" accept="image/*">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Keterangan Tambahan</label>
                <textarea name="keterangan" class="form-control" rows="2" placeholder="Detail penyelenggara atau catatan lain..."></textarea>
            </div>

            <div class="d-grid">
                <button type="submit" name="simpan" class="btn btn-success fw-bold py-2 shadow-sm">
                    <i class="fas fa-save me-2"></i> SIMPAN PRESTASI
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
        $('.select2').select2({ theme: 'bootstrap-5' });
        hitungPoin(); // Hitung awal
    });

    function hitungPoin() {
        const tingkat = document.getElementById('tingkat').value;
        const peringkat = document.getElementById('peringkat').value;
        let poin = 0;

        // Logika Poin Sederhana (Bisa disesuaikan dengan aturan sekolah)
        // Base Poin berdasarkan Tingkat
        let base = 0;
        if(tingkat == 'sekolah') base = 10;
        else if(tingkat == 'kecamatan') base = 20;
        else if(tingkat == 'kabupaten') base = 30;
        else if(tingkat == 'provinsi') base = 50;
        else if(tingkat == 'nasional') base = 75;
        else if(tingkat == 'internasional') base = 100;

        // Multiplier berdasarkan Peringkat
        if(peringkat == 'juara_1') poin = base;
        else if(peringkat == 'juara_2') poin = base * 0.8; // 80%
        else if(peringkat == 'juara_3') poin = base * 0.6; // 60%
        else if(peringkat == 'harapan') poin = base * 0.4; // 40%
        else if(peringkat == 'partisipasi') poin = 5; // Flat poin partisipasi

        document.getElementById('inputPoin').value = Math.round(poin);
    }
</script>