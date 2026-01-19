<?php
include '../../config/koneksi.php';

// A. LOGIKA PENYIMPANAN DATA
if (isset($_POST['simpan_absensi'])) {
    $mapel_id = $_POST['mapel_id'];
    $tanggal = $_POST['tanggal'];
    $siswa_ids = $_POST['siswa_id']; // Array siswa
    $status_list = $_POST['status']; // Array status
    
    // Loop untuk simpan setiap siswa
    foreach ($siswa_ids as $key => $id_siswa) {
        $status = $status_list[$id_siswa]; // Ambil status berdasarkan ID siswa
        
        // Cek apakah sudah ada absen di tanggal & mapel sama? (Opsional, untuk mencegah duplikasi)
        // Disini kita langsung Insert saja untuk demo
        $query = "INSERT INTO absensi (siswa_id, mapel_id, tanggal, status) 
                  VALUES ('$id_siswa', '$mapel_id', '$tanggal', '$status')";
        mysqli_query($koneksi, $query);
    }
    
    echo "<script>alert('Absensi Berhasil Disimpan!');window.location='index.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Input Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Input Absensi Kelas</h5>
        </div>
        <div class="card-body">
            
            <form method="GET" class="row g-3 mb-4 border-bottom pb-4">
                <div class="col-md-4">
                    <label class="form-label">Pilih Kelas</label>
                    <select name="kelas_id" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <?php
                        $q_kelas = mysqli_query($koneksi, "SELECT * FROM kelas WHERE status='aktif'");
                        while($k = mysqli_fetch_assoc($q_kelas)) {
                            $selected = (isset($_GET['kelas_id']) && $_GET['kelas_id'] == $k['id']) ? 'selected' : '';
                            echo "<option value='{$k['id']}' $selected>{$k['nama_kelas']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-info text-white w-100">Tampilkan Siswa</button>
                </div>
            </form>

            <?php if (isset($_GET['kelas_id'])): ?>
                <?php
                $kelas_id = $_GET['kelas_id'];
                // Ambil siswa di kelas tersebut
                $q_siswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE kelas_id='$kelas_id' AND status='aktif' ORDER BY nama_lengkap ASC");
                ?>
                
                <form method="POST" action="">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Mata Pelajaran</label>
                            <select name="mapel_id" class="form-select" required>
                                <?php
                                $q_mapel = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran WHERE status='aktif'");
                                while($m = mysqli_fetch_assoc($q_mapel)){
                                    echo "<option value='{$m['id']}'>{$m['nama_mapel']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                    </div>

                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th width="40%">Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; while($s = mysqli_fetch_assoc($q_siswa)): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td>
                                    <?= $s['nama_lengkap']; ?>
                                    <input type="hidden" name="siswa_id[]" value="<?= $s['id']; ?>">
                                </td>
                                <td>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status[<?= $s['id']; ?>]" value="hadir" checked required>
                                        <label class="form-check-label text-success">Hadir</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status[<?= $s['id']; ?>]" value="sakit">
                                        <label class="form-check-label text-warning">Sakit</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status[<?= $s['id']; ?>]" value="izin">
                                        <label class="form-check-label text-info">Izin</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status[<?= $s['id']; ?>]" value="alfa">
                                        <label class="form-check-label text-danger">Alfa</label>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    
                    <div class="text-end mt-3">
                        <button type="submit" name="simpan_absensi" class="btn btn-success btn-lg"><i class="fas fa-save"></i> Simpan Absensi</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>