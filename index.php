<?php
session_start();

// 1. Cek apakah user sudah login?
// Jika belum, tendang balik ke halaman login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: auth/login.php");
    exit;
}

// 2. Include Konfigurasi & Layout
// Pastikan path file benar sesuai struktur folder
include 'config/koneksi.php';
include 'layout/header.php'; 
?>

<div class="row">
    <div class="col-md-12">
        <?php include 'pages/dashboard.php'; ?>
    </div>
</div>

</div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>