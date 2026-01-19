<?php
include '../../config/koneksi.php';
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Cek Relasi: Apakah mapel ini sudah dipakai di data Absensi?
    $cek_absen = mysqli_query($koneksi, "SELECT * FROM absensi WHERE mapel_id='$id'");
    
    if(mysqli_num_rows($cek_absen) > 0) {
        echo "<script>
                alert('Gagal Hapus! Mata pelajaran ini sudah memiliki riwayat absensi.');
                window.location='index.php';
              </script>";
    } else {
        $hapus = mysqli_query($koneksi, "DELETE FROM mata_pelajaran WHERE id='$id'");
        
        if ($hapus) {
            echo "<script>alert('Data berhasil dihapus!'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus database.'); window.location='index.php';</script>";
        }
    }
}
?>