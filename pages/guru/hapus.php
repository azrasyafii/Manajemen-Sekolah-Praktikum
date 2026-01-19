<?php
include '../../config/koneksi.php';
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Validasi: Jangan hapus Admin atau Diri Sendiri
    if ($id == $_SESSION['id_user']) {
        echo "<script>alert('Anda tidak bisa menghapus akun sendiri!'); window.location='index.php';</script>";
        exit;
    }

    // OPSI 1: Hapus Permanen (Data Relasi akan menjadi NULL karena Constraint SET NULL di DB)
    // Berdasarkan skema tabel User Anda[cite: 1], constraint 'On Delete' adalah 'SET NULL'.
    // Jadi aman untuk dihapus, data kelas/mapel tidak akan hilang, cuma guru_id jadi NULL.
    
    $hapus = mysqli_query($koneksi, "DELETE FROM users WHERE id='$id' AND role='guru'");
    
    if ($hapus) {
        echo "<script>alert('Data Guru berhasil dihapus!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data.'); window.location='index.php';</script>";
    }
}
?>