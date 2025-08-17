<!-- Fail kawalan-admin.php untuk mengawal akses pengguna -->
<?php
session_start();

# Menyemak nilai pembolehubah session['tahap']
if (!empty($_SESSION['tahap'])) {
    if ($_SESSION['tahap'] != "ADMIN") {
        # Jika pengguna bukan ADMIN, halang akses
        die("<script>alert('Sila login'); window.location.href='logout.php';</script>");
    }
} else {
    # Jika sesi kosong, halang akses
    die("<script>alert('Sila login'); window.location.href='logout.php';</script>");
}
?>