<?php
include '../../config/koneksi.php';
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Cek apakah kelas dipakai di tabel siswa? (Validasi Integritas Data)
    $cek_siswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE kelas_id='$id'");
    
    if(mysqli_num_rows($cek_siswa) > 0) {
        echo "<script>
                alert('Gagal Hapus! Kelas ini masih memiliki Siswa aktif.');
                window.location='index.php';
              </script>";
    } else {
        $hapus = mysqli_query($koneksi, "DELETE FROM kelas WHERE id='$id'");
        if ($hapus) {
            echo "<script>alert('Data berhasil dihapus!');window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal hapus database.');window.location='index.php';</script>";
        }
    }
}
?>