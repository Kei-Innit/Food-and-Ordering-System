<!-- Tajuk sistem. Akan dipaparkan atas antaramuka -->
<h1 align='center'>Sistem Tempahan Makanan Kayu Api</h1>
<hr>

<nav align='center'>
<?php
session_start(); // Ensure session is started

// Untuk memaparkan bilangan pada cart
$bil = isset($_SESSION['orders']) ? "<span style='color:red;'>[" . count($_SESSION['orders']) . "]</span>" : "";

if (!empty($_SESSION['tahap'])) {
    // Menu admin dipaparkan sekiranya admin telah login
    if ($_SESSION['tahap'] == "ADMIN") {
        echo "<a href='menu.php'>Menu</a> | ";
        echo "<a href='tempah-cart.php'>Cart{$bil}</a> | ";
        echo "<a href='tempah-sejarah.php'>Sejarah Tempahan</a> | ";
        echo "<a href='pengguna-senarai.php'>Senarai Pengguna</a> | ";
        echo "<a href='menu-senarai.php'>Senarai Menu</a> | ";
        echo "<a href='laporan.php'>Laporan Tempahan</a> | ";
        echo "<a href='logout.php'>Logout</a>";
    } elseif ($_SESSION['tahap'] == "PEMBELI") {
        // Menu pembeli dipaparkan sekiranya pembeli telah login
        echo "<a href='menu.php'>Menu</a> | ";
        echo "<a href='tempah-cart.php'>Cart{$bil}</a> | ";
        echo "<a href='tempah-sejarah.php'>Sejarah Tempahan</a> | ";
        echo "<a href='logout.php'>Logout</a>";
    }
} else {
    // Menu Laman Utama dipaparkan sekiranya admin atau pembeli tidak login
    echo "<a href='index.php'>Laman Utama</a> | ";
    echo "<a href='login.php'>Log Masuk</a> | ";
    echo "<a href='signup.php'>Daftar Sini</a>";
}
?>
</nav>
<hr>

<article align='center'>
<!-- Content here -->
</article>
