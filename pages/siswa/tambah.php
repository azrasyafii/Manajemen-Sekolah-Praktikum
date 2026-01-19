<?php
include '../../config/koneksi.php';
session_start();

if (isset($_POST['simpan'])) {
    $nisn   = mysqli_real_escape_string($koneksi, $_POST['nisn']);
    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jk     = $_POST['jk'];
    $kelas  = $_POST['kelas_id'];
    
    // LOGIKA UPLOAD FOTO
    $foto_nama = $_FILES['foto']['name'];
    $foto_tmp  = $_FILES['foto']['tmp_name']; // Lokasi sementara
    
    // Jika user mengupload foto
    if($foto_nama != "") {
        // Ekstensi yang diperbolehkan
        $ekstensi_diperbolehkan = array('png','jpg','jpeg');
        $x = explode('.', $foto_nama);
        $ekstensi = strtolower(end($x));
        
        // Buat nama file baru agar tidak bentrok (Pake timestamp)
        $nama_file_baru = time() . '-' . $foto_nama; 
        $path_folder = "../../assets/img/siswa/" . $nama_file_baru;

        if(in_array($ekstensi, $ekstensi_diperbolehkan) === true){
            // Pindahkan file ke folder tujuan
            move_uploaded_file($foto_tmp, $path_folder);
            
            // Simpan nama file ke variabel untuk DB
            $foto_db = $nama_file_baru; 
        } else {
            echo "<script>alert('Ekstensi gambar harus JPG atau PNG!'); window.location='tambah.php';</script>";
            exit;
        }
    } else {
        $foto_db = null; // Jika tidak upload, set null
    }

    // Insert Data
    $query = "INSERT INTO siswa (nisn, nama_lengkap, jenis_kelamin, kelas_id, foto, status) 
              VALUES ('$nisn', '$nama', '$jk', '$kelas', '$foto_db', 'aktif')";
            
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Siswa Berhasil Ditambahkan!');window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

include '../../layout/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="page-title text-primary">Tambah Siswa Baru</h3>
    <a href="index.php" class="btn btn-secondary rounded-pill px-4">Kembali</a>
</div>

<div class="card shadow col-md-8 mx-auto">
    <div class="card-body p-4">
        <form action="" method="POST" enctype="multipart/form-data">
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">NISN</label>
                    <input type="text" name="nisn" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Jenis Kelamin</label>
                    <select name="jk" class="form-select">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Kelas</label>
                    <select name="kelas_id" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        <?php
                        $q_kelas = mysqli_query($koneksi, "SELECT * FROM kelas WHERE status='aktif' ORDER BY tingkat, nama_kelas ASC");
                        while($k = mysqli_fetch_assoc($q_kelas)){
                            echo "<option value='".$k['id']."'>".$k['tingkat']." - ".$k['nama_kelas']."</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Foto Siswa</label>
                <input type="file" name="foto" class="form-control" accept=".jpg, .jpeg, .png">
                <small class="text-muted">Format: JPG/PNG. Maksimal 2MB disarankan.</small>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" name="simpan" class="btn btn-primary py-2 fw-bold">SIMPAN DATA</button>
            </div>
        </form>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>