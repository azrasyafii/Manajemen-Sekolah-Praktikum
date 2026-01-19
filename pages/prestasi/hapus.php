<?php
include '../../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Ambil data dulu sebelum dihapus (untuk tahu berapa poin yg harus dikurangi)
    $cek = mysqli_query($koneksi, "SELECT * FROM poin_prestasi WHERE id='$id'");
    $data = mysqli_fetch_assoc($cek);
    
    if ($data) {
        $siswa_id = $data['siswa_id'];
        $poin     = $data['poin'];

        // Hapus Data
        $hapus = mysqli_query($koneksi, "DELETE FROM poin_prestasi WHERE id='$id'");
        
        if ($hapus) {
            // Kurangi Poin di Tabel Siswa
            mysqli_query($koneksi, "UPDATE siswa SET total_poin_prestasi = GREATEST(0, total_poin_prestasi - $poin) WHERE id='$siswa_id'");
            
            echo "<script>alert('Data dihapus & Poin dikembalikan!'); window.location='riwayat.php';</script>";
        }
    }
}
?>