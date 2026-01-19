<?php
include '../../config/koneksi.php';
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Ambil data poin & siswa_id dari URL (dikirim dari tombol hapus)
    // Atau query ulang biar lebih aman
    
    $cek = mysqli_query($koneksi, "SELECT * FROM poin_pelanggaran WHERE id='$id'");
    $data = mysqli_fetch_assoc($cek);
    
    if($data) {
        $siswa_id = $data['siswa_id'];
        $poin_dihapus = $data['poin'];

        // 1. Hapus Data Pelanggaran
        $hapus = mysqli_query($koneksi, "DELETE FROM poin_pelanggaran WHERE id='$id'");
        
        if ($hapus) {
            // 2. KURANGI Total Poin di Tabel Siswa (Rollback)
            // Pastikan tidak minus
            mysqli_query($koneksi, "UPDATE siswa SET total_poin_pelanggaran = GREATEST(0, total_poin_pelanggaran - $poin_dihapus) WHERE id='$siswa_id'");
            
            echo "<script>alert('Data pelanggaran dihapus & Poin siswa dikembalikan.'); window.location='riwayat.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus database.'); window.location='riwayat.php';</script>";
        }
    } else {
        echo "<script>alert('Data tidak ditemukan.'); window.location='riwayat.php';</script>";
    }
}
?>